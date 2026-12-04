<?php

class mouvement_credit
{
    private $bdd;

    public function __construct($bdd)
    {
        $this->bdd = $bdd;
    }

    public function ajoutermouvement($type_mouvement, $montant, $description, $source, $date_mouvement, $id_portefeuille, $id_stripe = null, $id_resultat = null, $id_inscription = null)
    {
        $req = $this->bdd->prepare('INSERT INTO mouvement_credit (type_mouvement, montant, description, source, date_mouvement, id_portefeuille, id_stripe, id_resultat, id_inscription) VALUES (:type_mouvement, :montant, :description, :source, :date_mouvement, :id_portefeuille, :id_stripe, :id_resultat, :id_inscription)');
        $req->bindParam(':type_mouvement', $type_mouvement);
        $req->bindParam(':montant', $montant, PDO::PARAM_INT);
        $req->bindParam(':description', $description);
        $req->bindParam(':source', $source);
        $req->bindParam(':date_mouvement', $date_mouvement);
        $req->bindParam(':id_portefeuille', $id_portefeuille, PDO::PARAM_INT);
        $req->bindParam(':id_stripe', $id_stripe);
        $req->bindParam(':id_resultat', $id_resultat);
        $req->bindParam(':id_inscription', $id_inscription);
        return $req->execute();
    }

    public function selectByPortefeuille($id_portefeuille)
    {
        $req = $this->bdd->prepare('SELECT * FROM mouvement_credit WHERE id_portefeuille = :id_portefeuille ORDER BY date_mouvement DESC, id DESC');
        $req->bindParam(':id_portefeuille', $id_portefeuille, PDO::PARAM_INT);
        $req->execute();
        return $req->fetchAll();
    }

    public function detacherInscription($id_inscription)
    {
        $req = $this->bdd->prepare('UPDATE mouvement_credit SET id_inscription = NULL WHERE id_inscription = :id_inscription');
        $req->bindParam(':id_inscription', $id_inscription, PDO::PARAM_INT);
        return $req->execute();
    }

    public function detacherResultat($id_resultat)
    {
        $req = $this->bdd->prepare('UPDATE mouvement_credit SET id_resultat = NULL WHERE id_resultat = :id_resultat');
        $req->bindParam(':id_resultat', $id_resultat, PDO::PARAM_INT);
        return $req->execute();
    }
}
?>
