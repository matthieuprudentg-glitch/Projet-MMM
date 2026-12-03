<?php

class tournoi
{
    private $bdd;

    public function __construct($bdd)
    {
        $this->bdd = $bdd;
    }

    private function validertournoi($nb_place, $date_debut, $date_fin, $prix_acces, $cash_prize, $type_organisateur, $id_joueur_organisateur, $id_enseigne_organisatrice)
    {
        // filter_var verifie le type du nombre : INT pour un entier, FLOAT pour un decimal. Sinon ca renvoie false.
        $nb_place = filter_var($nb_place, FILTER_VALIDATE_INT);
        $prix_acces = filter_var($prix_acces, FILTER_VALIDATE_FLOAT);
        $cash_prize = filter_var($cash_prize, FILTER_VALIDATE_FLOAT);

        if ($nb_place === false || $nb_place <= 0) {
            return false;
        }
        if ($prix_acces === false || $prix_acces < 0) {
            return false;
        }
        if ($cash_prize === false || $cash_prize < 0) {
            return false;
        }

        // strtotime transforme la date en secondes pour la comparer. (string) met la valeur en texte.
        $debut = strtotime((string) $date_debut);
        $fin = strtotime((string) $date_fin);

        if ($debut === false || $fin === false) {
            return false;
        }
        // On remet la date au format SQL pour refuser un mauvais format ou une date impossible comme le 30 fevrier.
        if (date('Y-m-d H:i:s', $debut) !== $date_debut) {
            return false;
        }
        if (date('Y-m-d H:i:s', $fin) !== $date_fin) {
            return false;
        }
        if ($fin <= $debut) {
            return false;
        }

        if ($type_organisateur === 'joueur') {
            if ($id_enseigne_organisatrice !== null) {
                return false;
            }
            $id_organisateur = $id_joueur_organisateur;
        } elseif ($type_organisateur === 'enseigne') {
            if ($id_joueur_organisateur !== null) {
                return false;
            }
            $id_organisateur = $id_enseigne_organisatrice;
        } else {
            return false;
        }

        $id_organisateur = filter_var($id_organisateur, FILTER_VALIDATE_INT);
        if ($id_organisateur === false || $id_organisateur <= 0) {
            return false;
        }

        return true;
    }

    public function ajoutertournoi($nom, $nb_place, $date_debut, $date_fin, $id_jeu, $description = null, $prix_acces = 0, $cash_prize = 0, $statut = null, $type_tournoi = null, $type_organisateur = null, $id_joueur_organisateur = null, $id_enseigne_organisatrice = null)
    {
        
        if ($id_joueur_organisateur === '') {
            $id_joueur_organisateur = null;
        }
        if ($id_enseigne_organisatrice === '') {
            $id_enseigne_organisatrice = null;
        }

        if (!$this->validertournoi($nb_place, $date_debut, $date_fin, $prix_acces, $cash_prize, $type_organisateur, $id_joueur_organisateur, $id_enseigne_organisatrice)) {
            return false;
        }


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
        
        if ($id_joueur_organisateur === '') {
            $id_joueur_organisateur = null;
        }
        if ($id_enseigne_organisatrice === '') {
            $id_enseigne_organisatrice = null;
        }

        if (!$this->validertournoi($nb_place, $date_debut, $date_fin, $prix_acces, $cash_prize, $type_organisateur, $id_joueur_organisateur, $id_enseigne_organisatrice)) {
            return false;
        }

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
