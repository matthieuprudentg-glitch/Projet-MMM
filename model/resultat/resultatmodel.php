<?php

class resultat
{
    private $bdd;

    public function __construct($bdd)
    {
        $this->bdd = $bdd;
    }

    public function ajouterresultat($classement, $id_inscription, $score = null, $gain_credit = 0, $statut_attribution = null, $date_attribution = null)
    {
        $req = $this->bdd->prepare('INSERT INTO resultat (classement, score, gain_credit, statut_attribution, date_attribution, id_inscription) VALUES (:classement, :score, :gain_credit, :statut_attribution, :date_attribution, :id_inscription)');
        $req->bindParam(':classement', $classement, PDO::PARAM_INT);
        $req->bindParam(':score', $score);
        $req->bindParam(':gain_credit', $gain_credit);
        $req->bindParam(':statut_attribution', $statut_attribution);
        $req->bindParam(':date_attribution', $date_attribution);
        $req->bindParam(':id_inscription', $id_inscription, PDO::PARAM_INT);
        return $req->execute();
    }

    public function supprimerresultat($id)
    {
        $req = $this->bdd->prepare('DELETE FROM resultat WHERE id = ?');
        return $req->execute([$id]);
    }

    public function updateresultat($id, $classement, $id_inscription, $score, $gain_credit, $statut_attribution, $date_attribution)
    {
        $req = $this->bdd->prepare('UPDATE resultat SET classement = :classement, score = :score, gain_credit = :gain_credit, statut_attribution = :statut_attribution, date_attribution = :date_attribution, id_inscription = :id_inscription WHERE id = :id');
        $req->bindParam(':classement', $classement, PDO::PARAM_INT);
        $req->bindParam(':score', $score);
        $req->bindParam(':gain_credit', $gain_credit);
        $req->bindParam(':statut_attribution', $statut_attribution);
        $req->bindParam(':date_attribution', $date_attribution);
        $req->bindParam(':id_inscription', $id_inscription, PDO::PARAM_INT);
        $req->bindParam(':id', $id, PDO::PARAM_INT);
        return $req->execute();
    }

    public function selectALLresultat()
    {
        $req = $this->bdd->prepare('SELECT * FROM resultat');
        $req->execute();
        return $req->fetchAll();
    }

    public function selectresultat($id)
    {
        $req = $this->bdd->prepare('SELECT * FROM resultat WHERE id = ?');
        $req->execute([$id]);
        return $req->fetch();
    }
}

