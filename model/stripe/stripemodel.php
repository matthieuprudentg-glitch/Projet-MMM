<?php

class stripe
{
    private $bdd;

    public function __construct($bdd)
    {
        $this->bdd = $bdd;
    }

    public function ajouterpaiement($montant_euros, $montant_credit, $stripe_payment_id, $date_paiement, $statut_paiement, $id_portefeuille, $devise = 'eur', $mode_paiement = 'simule')
    {
        $req = $this->bdd->prepare('INSERT INTO stripe (montant_euros, montant_credit, devise, mode_paiement, stripe_payment_id, date_paiement, statut_paiement, id_portefeuille) VALUES (:montant_euros, :montant_credit, :devise, :mode_paiement, :stripe_payment_id, :date_paiement, :statut_paiement, :id_portefeuille)');
        $req->bindParam(':montant_euros', $montant_euros);
        $req->bindParam(':montant_credit', $montant_credit, PDO::PARAM_INT);
        $req->bindParam(':devise', $devise);
        $req->bindParam(':mode_paiement', $mode_paiement);
        $req->bindParam(':stripe_payment_id', $stripe_payment_id);
        $req->bindParam(':date_paiement', $date_paiement);
        $req->bindParam(':statut_paiement', $statut_paiement);
        $req->bindParam(':id_portefeuille', $id_portefeuille, PDO::PARAM_INT);
        $req->execute();
        return $this->bdd->lastInsertId();
    }

    public function updateStatut($stripe_payment_id, $statut_paiement)
    {
        $req = $this->bdd->prepare('UPDATE stripe SET statut_paiement = :statut_paiement WHERE stripe_payment_id = :stripe_payment_id');
        $req->bindParam(':statut_paiement', $statut_paiement);
        $req->bindParam(':stripe_payment_id', $stripe_payment_id);
        return $req->execute();
    }

    public function selectByPaymentId($stripe_payment_id)
    {
        $req = $this->bdd->prepare('SELECT * FROM stripe WHERE stripe_payment_id = :stripe_payment_id');
        $req->bindParam(':stripe_payment_id', $stripe_payment_id);
        $req->execute();
        return $req->fetch();
    }

    public function selectByPortefeuille($id_portefeuille)
    {
        $req = $this->bdd->prepare('SELECT * FROM stripe WHERE id_portefeuille = :id_portefeuille ORDER BY date_paiement DESC, id DESC');
        $req->bindParam(':id_portefeuille', $id_portefeuille, PDO::PARAM_INT);
        $req->execute();
        return $req->fetchAll();
    }
}
?>
