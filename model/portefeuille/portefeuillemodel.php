<?php

class portefeuille
{
    private $bdd;

    public function __construct($bdd)
    {
        $this->bdd = $bdd;
    }

    public function ajouterportefeuille($date_creation, $id_joueur, $solde = 0)
    {
        $req = $this->bdd->prepare('INSERT INTO portefeuille (date_creation, solde, id_joueur) VALUES (:date_creation, :solde, :id_joueur)');
        $req->bindParam(':date_creation', $date_creation);
        $req->bindParam(':solde', $solde);
        $req->bindParam(':id_joueur', $id_joueur, PDO::PARAM_INT);
        return $req->execute();
    }

    public function supprimerportefeuille($id)
    {
        $req = $this->bdd->prepare('DELETE FROM portefeuille WHERE id = ?');
        return $req->execute([$id]);
    }

    public function updateportefeuille($id, $date_creation, $id_joueur, $solde)
    {
        $req = $this->bdd->prepare('UPDATE portefeuille SET date_creation = :date_creation, solde = :solde, id_joueur = :id_joueur WHERE id = :id');
        $req->bindParam(':date_creation', $date_creation);
        $req->bindParam(':solde', $solde);
        $req->bindParam(':id_joueur', $id_joueur, PDO::PARAM_INT);
        $req->bindParam(':id', $id, PDO::PARAM_INT);
        return $req->execute();
    }

    public function selectALLportefeuille()
    {
        $req = $this->bdd->prepare('SELECT * FROM portefeuille');
        $req->execute();
        return $req->fetchAll();
    }

    public function selectportefeuille($id)
    {
        $req = $this->bdd->prepare('SELECT * FROM portefeuille WHERE id = ?');
        $req->execute([$id]);
        return $req->fetch();
    }
}

