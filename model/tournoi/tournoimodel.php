<?php

class tournoi
{
    private $bdd;

    public function __construct($bdd)
    {
        $this->bdd = $bdd;
    }

    public function ajoutertournoi($nom, $nb_place, $date_debut, $date_fin, $id_jeu, $description = null, $prix_acces = 0, $cash_prize = 0, $statut = null, $type_tournoi = null, $type_organisateur = null, $id_joueur_organisateur = null, $id_enseigne_organisatrice = null)
    {

        $req = $this->bdd->prepare('INSERT INTO tournoi (nom, description, prix_acces, cash_prize, nb_place, date_debut, date_fin, statut, type_tournoi, type_organisateur, id_jeu, id_joueur_organisateur, id_enseigne_organisatrice) VALUES (:nom, :description, :prix_acces, :cash_prize, :nb_place, :date_debut, :date_fin, :statut, :type_tournoi, :type_organisateur, :id_jeu, :id_joueur_organisateur, :id_enseigne_organisatrice)');
        $req->bindParam(':nom', $nom);
        $req->bindParam(':description', $description);
        $req->bindParam(':prix_acces', $prix_acces);
        $req->bindParam(':cash_prize', $cash_prize);
        $req->bindParam(':nb_place', $nb_place);
        $req->bindParam(':date_debut', $date_debut);
        $req->bindParam(':date_fin', $date_fin);
        $req->bindParam(':statut', $statut);
        $req->bindParam(':type_tournoi', $type_tournoi);
        $req->bindParam(':type_organisateur', $type_organisateur);
        $req->bindParam(':id_jeu', $id_jeu);
        $req->bindParam(':id_joueur_organisateur', $id_joueur_organisateur);
        $req->bindParam(':id_enseigne_organisatrice', $id_enseigne_organisatrice);
        return $req->execute();
    }

    public function supprimertournoi($id)
    {
        $req = $this->bdd->prepare('DELETE FROM tournoi WHERE id = ?');
        return $req->execute([$id]);
    }

    public function updatetournoi($id, $nom, $nb_place, $date_debut, $date_fin, $id_jeu, $description, $prix_acces, $cash_prize, $statut, $type_tournoi, $type_organisateur, $id_joueur_organisateur, $id_enseigne_organisatrice)
    {
        $req = $this->bdd->prepare('UPDATE tournoi SET nom = :nom, description = :description, prix_acces = :prix_acces, cash_prize = :cash_prize, nb_place = :nb_place, date_debut = :date_debut, date_fin = :date_fin, statut = :statut, type_tournoi = :type_tournoi, type_organisateur = :type_organisateur, id_jeu = :id_jeu, id_joueur_organisateur = :id_joueur_organisateur, id_enseigne_organisatrice = :id_enseigne_organisatrice WHERE id = :id');
        $req->bindParam(':nom', $nom);
        $req->bindParam(':description', $description);
        $req->bindParam(':prix_acces', $prix_acces);
        $req->bindParam(':cash_prize', $cash_prize);
        $req->bindParam(':nb_place', $nb_place);
        $req->bindParam(':date_debut', $date_debut);
        $req->bindParam(':date_fin', $date_fin);
        $req->bindParam(':statut', $statut);
        $req->bindParam(':type_tournoi', $type_tournoi);
        $req->bindParam(':type_organisateur', $type_organisateur);
        $req->bindParam(':id_jeu', $id_jeu);
        $req->bindParam(':id_joueur_organisateur', $id_joueur_organisateur);
        $req->bindParam(':id_enseigne_organisatrice', $id_enseigne_organisatrice);
        $req->bindParam(':id', $id);
        return $req->execute();
    }

    public function selectALLtournoi()
    {
        $req = $this->bdd->prepare('SELECT * FROM tournoi');
        $req->execute();
        return $req->fetchAll();
    }

    public function selecttournoi($id)
    {
        $req = $this->bdd->prepare('SELECT * FROM tournoi WHERE id = ?');
        $req->execute([$id]);
        return $req->fetch();
    }
}
