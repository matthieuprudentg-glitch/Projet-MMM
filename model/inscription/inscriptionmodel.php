<?php

class inscription
{
    private $bdd;

    public function __construct($bdd)
    {
        $this->bdd = $bdd;
    }

    private function verifierinscription($id_joueur, $id_tournoi, $id = null)
    {
        $req = $this->bdd->prepare('SELECT nb_place, prix_acces, statut, date_debut FROM tournoi WHERE id = ? FOR UPDATE');
        if (!$req->execute([$id_tournoi])) {
            return false;
        }
        $tournoi = $req->fetch(PDO::FETCH_ASSOC);
        if (!$tournoi || $tournoi['prix_acces'] === null || $tournoi['prix_acces'] < 0) {
            return false;
        }
        if ($tournoi['statut'] === 'termine') {
            return false;
        }
        if (strtotime($tournoi['date_debut']) <= time()) {
            return false;
        }

        if ($id !== null) {
            $req = $this->bdd->prepare('SELECT id FROM inscription WHERE id = ? FOR UPDATE');
            if (!$req->execute([$id]) || !$req->fetch()) {
                return false;
            }
        }

        $id_exclu = 0;
        if ($id !== null) {
            $id_exclu = $id;
        }
        $req = $this->bdd->prepare('SELECT id, id_joueur FROM inscription WHERE id_tournoi = ? AND id <> ? FOR UPDATE');
        if (!$req->execute([$id_tournoi, $id_exclu])) {
            return false;
        }
        $inscriptions = $req->fetchAll(PDO::FETCH_ASSOC);
        if (count($inscriptions) >= $tournoi['nb_place']) {
            return false;
        }
        foreach ($inscriptions as $insc) {
            if ((int) $insc['id_joueur'] === (int) $id_joueur) {
                return false;
            }
        }

        if ($tournoi['prix_acces'] > 0) {
            $req = $this->bdd->prepare('SELECT id FROM portefeuille WHERE id_joueur = ? AND solde >= ? FOR UPDATE');
            if (!$req->execute([$id_joueur, $tournoi['prix_acces']]) || !$req->fetch()) {
                return false;
            }
        }

        return true;
    }

    private function enregistrerinscription($id_joueur, $id_tournoi, $date_inscription, $id = null)
    {
        // inTransaction() dit si une transaction est deja ouverte. Le ! inverse la reponse.
        $transaction_ouverte_ici = !$this->bdd->inTransaction();
        if ($transaction_ouverte_ici) {
            // beginTransaction() demarre un groupe d'operations qu'on pourra valider ou annuler ensemble.
            if (!$this->bdd->beginTransaction()) {
                return false;
            }
        }

        // try permet de recuperer une erreur dans le catch si une operation plante.
        try {
            $reussi = false;

            if ($this->verifierinscription($id_joueur, $id_tournoi, $id)) {
                if ($id === null) {
                    $req = $this->bdd->prepare('INSERT INTO inscription (id_joueur, id_tournoi, date_inscription) VALUES (?, ?, ?)');
                    $reussi = $req->execute([$id_joueur, $id_tournoi, $date_inscription]);
                } else {
                    $req = $this->bdd->prepare('UPDATE inscription SET id_joueur = ?, id_tournoi = ?, date_inscription = ? WHERE id = ?');
                    $reussi = $req->execute([$id_joueur, $id_tournoi, $date_inscription, $id]);
                }
            }

            // On termine seulement la transaction qu'on a ouverte ici, pas celle ouverte ailleurs.
            if ($transaction_ouverte_ici) {
                if ($reussi) {
                    // commit() valide les changements et libere les verrous.
                    $reussi = $this->bdd->commit();
                } else {
                    // rollBack() annule les changements de la transaction et libere les verrous.
                    $this->bdd->rollBack();
                }
            }

            return $reussi;
        } catch (Throwable $erreur) {
            // Throwable recupere les erreurs techniques : on annule si notre transaction est encore ouverte.
            if ($transaction_ouverte_ici && $this->bdd->inTransaction()) {
                $this->bdd->rollBack();
            }
            // On renvoie l'erreur au code qui a appele la fonction pour qu'il puisse la gerer.
            throw $erreur;
        }
    }

    public function ajouterinscription($id_joueur, $id_tournoi, $date_inscription)
    {
        return $this->enregistrerinscription($id_joueur, $id_tournoi, $date_inscription);
    }

    public function supprimerinscription($id)
    {
        $req = $this->bdd->prepare('DELETE FROM inscription WHERE id = ?');
        return $req->execute([$id]);
    }

    public function updateinscription($id, $id_joueur, $id_tournoi, $date_inscription)
    {
        return $this->enregistrerinscription($id_joueur, $id_tournoi, $date_inscription, $id);
    }

    public function selectALLinscription()
    {
        $req = $this->bdd->prepare('SELECT * FROM inscription');
        $req->execute();
        return $req->fetchAll();
    }

    public function selectinscription($id)
    {
        $req = $this->bdd->prepare('SELECT * FROM inscription WHERE id = ?');
        $req->execute([$id]);
        return $req->fetch();
    }

    public function estInscrit($id_joueur, $id_tournoi)
    {
        $req = $this->bdd->prepare('SELECT id FROM inscription WHERE id_joueur = :id_joueur AND id_tournoi = :id_tournoi');
        $req->bindParam(':id_joueur', $id_joueur, PDO::PARAM_INT);
        $req->bindParam(':id_tournoi', $id_tournoi, PDO::PARAM_INT);
        $req->execute();
        return $req->fetch() !== false;
    }

    public function selectByJoueur($id_joueur)
    {
        $req = $this->bdd->prepare('SELECT inscription.*, tournoi.nom AS tournoi_nom, tournoi.date_debut, tournoi.statut AS tournoi_statut, tournoi.prix_acces, jeu.nom AS jeu_nom FROM inscription INNER JOIN tournoi ON inscription.id_tournoi = tournoi.id INNER JOIN jeu ON tournoi.id_jeu = jeu.id WHERE inscription.id_joueur = :id_joueur ORDER BY tournoi.date_debut ASC');
        $req->bindParam(':id_joueur', $id_joueur, PDO::PARAM_INT);
        $req->execute();
        return $req->fetchAll();
    }

    public function selectByTournoi($id_tournoi)
    {
        $req = $this->bdd->prepare('SELECT inscription.*, joueur.pseudo, joueur.nom, joueur.prenom FROM inscription INNER JOIN joueur ON inscription.id_joueur = joueur.id WHERE inscription.id_tournoi = :id_tournoi ORDER BY inscription.date_inscription ASC');
        $req->bindParam(':id_tournoi', $id_tournoi, PDO::PARAM_INT);
        $req->execute();
        return $req->fetchAll();
    }

    public function selectByJoueurEtTournoi($id_joueur, $id_tournoi)
    {
        $req = $this->bdd->prepare('SELECT * FROM inscription WHERE id_joueur = :id_joueur AND id_tournoi = :id_tournoi LIMIT 1');
        $req->bindParam(':id_joueur', $id_joueur, PDO::PARAM_INT);
        $req->bindParam(':id_tournoi', $id_tournoi, PDO::PARAM_INT);
        $req->execute();
        return $req->fetch();
    }

    public function supprimerParTournoi($id_tournoi)
    {
        $req = $this->bdd->prepare('DELETE FROM inscription WHERE id_tournoi = :id_tournoi');
        $req->bindParam(':id_tournoi', $id_tournoi, PDO::PARAM_INT);
        return $req->execute();
    }
}
