<?php
session_start();

include('../../model/enseigne/enseignemodel.php');
include('../../model/portefeuille/portefeuillemodel.php');
include('../../bdd/bdd.php');

class PartenaireController
{
    private $enseigneModel;
    private $portefeuilleModel;

    public function __construct($bdd)
    {
        $this->enseigneModel = new enseigne($bdd);
        $this->portefeuilleModel = new portefeuille($bdd);
    }

    public function valider()
    {
        if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
            header('location: ../../index.php?page=partenaires');
            exit;
        }

        $id_enseigne = isset($_POST['id_enseigne']) ? (int) $_POST['id_enseigne'] : 0;
        $enseigne = $this->enseigneModel->selectenseigne($id_enseigne);

        if (!$enseigne) {
            $_SESSION['erreur_partenaire'] = 'Partenaire introuvable.';
            header('location: ../../index.php?page=partenaires');
            exit;
        }

        $this->enseigneModel->changerStatut($id_enseigne, 'accepte');
        $this->portefeuilleModel->creerPourEnseigneValidee($id_enseigne);

        $_SESSION['succes_partenaire'] = 'Partenaire accepté et crédité de 5000 crédits.';
        header('location: ../../index.php?page=partenaires');
        exit;
    }

    public function refuser()
    {
        if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
            header('location: ../../index.php?page=partenaires');
            exit;
        }

        $id_enseigne = isset($_POST['id_enseigne']) ? (int) $_POST['id_enseigne'] : 0;
        $enseigne = $this->enseigneModel->selectenseigne($id_enseigne);

        if (!$enseigne) {
            $_SESSION['erreur_partenaire'] = 'Partenaire introuvable.';
            header('location: ../../index.php?page=partenaires');
            exit;
        }

        $this->enseigneModel->changerStatut($id_enseigne, 'refuse');

        $_SESSION['succes_partenaire'] = 'Partenaire refusé.';
        header('location: ../../index.php?page=partenaires');
        exit;
    }

    public function modifierProfil()
    {
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'partenaire') {
            header('location: ../../index.php?page=profil');
            exit;
        }

        $description = isset($_POST['description']) ? trim($_POST['description']) : '';
        if ($description === '') {
            $description = null;
        }

        $categorie = isset($_POST['categorie']) ? $_POST['categorie'] : 'sponsor';
        $categories_autorisees = ['editeur', 'plateforme', 'media', 'evenement', 'sponsor'];
        if (!in_array($categorie, $categories_autorisees)) {
            $categorie = 'sponsor';
        }

        $logo = null;
        if (isset($_FILES['logo']) && $_FILES['logo']['error'] === 0) {
            $extension = strtolower(pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION));
            $extensions_autorisees = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

            if (!in_array($extension, $extensions_autorisees)) {
                $_SESSION['erreur_profil'] = 'Format de logo non autorisé (jpg, jpeg, png, webp, gif).';
                header('location: ../../index.php?page=profil');
                exit;
            }

            $dossier = '../../assets/img/partenaires/';
            if (!is_dir($dossier)) {
                mkdir($dossier, 0777, true);
            }

            $nom_fichier = time() . '_' . basename($_FILES['logo']['name']);
            $chemin_complet = $dossier . $nom_fichier;

            if (move_uploaded_file($_FILES['logo']['tmp_name'], $chemin_complet)) {
                $logo = 'assets/img/partenaires/' . $nom_fichier;
            }
        }

        $this->enseigneModel->modifierProfil($_SESSION['user_id'], $description, $categorie, $logo);

        $_SESSION['succes_profil'] = 'Profil partenaire mis à jour.';
        header('location: ../../index.php?page=profil');
        exit;
    }
}

if (isset($_POST['action'])) {
    $ctrl = new PartenaireController($bdd);

    if ($_POST['action'] === 'valider') {
        $ctrl->valider();
    } elseif ($_POST['action'] === 'refuser') {
        $ctrl->refuser();
    } elseif ($_POST['action'] === 'modifier_profil') {
        $ctrl->modifierProfil();
    }
}
?>
