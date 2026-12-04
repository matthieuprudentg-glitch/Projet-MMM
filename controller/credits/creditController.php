<?php
session_start();

include('../../model/portefeuille/portefeuillemodel.php');
include('../../model/stripe/stripemodel.php');
include('../../model/mouvement_credit/mouvementcreditmodel.php');
include('../../model/offres/offremodel.php');
include('../../bdd/bdd.php');

class CreditController
{
    private $portefeuilleModel;
    private $stripeModel;
    private $mouvementModel;
    private $offreModel;

    public function __construct($bdd)
    {
        $this->portefeuilleModel = new portefeuille($bdd);
        $this->stripeModel = new stripe($bdd);
        $this->mouvementModel = new mouvement_credit($bdd);
        $this->offreModel = new offre($bdd);
    }

    public function acheter()
    {
        if (!isset($_SESSION['user_id'])) {
            header('location: ../../index.php?page=connexion');
            exit;
        }

        if ($_SESSION['user_role'] !== 'joueur') {
            header('location: ../../index.php?page=accueil');
            exit;
        }

        $pack_id = isset($_POST['pack_id']) ? (int) $_POST['pack_id'] : 0;
        $pack = $this->offreModel->selectoffre($pack_id);

        if (!$pack) {
            $_SESSION['erreur_credits'] = 'Pack de crédits invalide.';
            header('location: ../../index.php?page=credits');
            exit;
        }

        $portefeuille = $this->portefeuilleModel->obtenirOuCreerPourJoueur($_SESSION['user_id']);

        $date_paiement = date('Y-m-d H:i:s');
        $stripe_payment_id = 'simu_' . uniqid();

        $id_stripe = $this->stripeModel->ajouterpaiement(
            $pack['prix'],
            $pack['credits'],
            $stripe_payment_id,
            $date_paiement,
            'paye',
            $portefeuille['id'],
            'eur',
            'simule'
        );

        $this->portefeuilleModel->ajouterCredits($portefeuille['id'], $pack['credits']);

        $description = 'Achat pack ' . $pack['nom'] . ' (' . $pack['credits'] . ' crédits)';
        $this->mouvementModel->ajoutermouvement(
            'achat',
            $pack['credits'],
            $description,
            'stripe_simule',
            $date_paiement,
            $portefeuille['id'],
            $id_stripe
        );

        $_SESSION['succes_credits'] = 'Achat validé : +' . $pack['credits'] . ' crédits ajoutés à votre portefeuille.';
        header('location: ../../index.php?page=credits&pack=' . $pack_id);
        exit;
    }
}

if (isset($_POST['action'])) {
    $ctrl = new CreditController($bdd);

    if ($_POST['action'] === 'acheter') {
        $ctrl->acheter();
    }
}
?>
