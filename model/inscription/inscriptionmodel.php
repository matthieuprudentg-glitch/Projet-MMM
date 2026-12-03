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
        // FOR UPDATE bloque le tournoi le temps de verifier, pour pas prendre deux fois la derniere place.
        $req = $this->bdd->prepare('SELECT nb_place, prix_acces FROM tournoi WHERE id = ? FOR UPDATE');
        if (!$req->execute([$id_tournoi])) {
            return false;
        }
        // FETCH_ASSOC permet de recuperer les valeurs avec le nom des colonnes, comme $tournoi['nb_place'].
        $tournoi = $req->fetch(PDO::FETCH_ASSOC);
        if (!$tournoi || $tournoi['prix_acces'] === null || $tournoi['prix_acces'] < 0) {
            return false;
        }

        if ($id !== null) {
            $req = $this->bdd->prepare('SELECT id FROM inscription WHERE id = ? FOR UPDATE');
            if (!$req->execute([$id]) || !$req->fetch()) {
                return false;
            }
        }

        // Si on modifie son inscription, on compte pas sa propre place comme une place deja prise.
        $id_exclu = 0;
        if ($id !== null) {
            $id_exclu = $id;
        }
        $req = $this->bdd->prepare('SELECT id FROM inscription WHERE id_tournoi = ? AND id <> ? FOR UPDATE');
        if (!$req->execute([$id_tournoi, $id_exclu])) {
            return false;
        }
        $inscriptions = $req->fetchAll(PDO::FETCH_ASSOC);
        if (count($inscriptions) >= $tournoi['nb_place']) {
            return false;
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
}
