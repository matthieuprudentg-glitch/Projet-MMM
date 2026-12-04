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

    public function selectByInscription($id_inscription)
    {
        $req = $this->bdd->prepare('SELECT * FROM resultat WHERE id_inscription = :id_inscription');
        $req->bindParam(':id_inscription', $id_inscription, PDO::PARAM_INT);
        $req->execute();
        return $req->fetch();
    }

    public function selectClassementTournoi($id_tournoi)
    {
        $req = $this->bdd->prepare('SELECT resultat.*, joueur.pseudo, joueur.nom, joueur.prenom FROM resultat INNER JOIN inscription ON resultat.id_inscription = inscription.id INNER JOIN joueur ON inscription.id_joueur = joueur.id WHERE inscription.id_tournoi = :id_tournoi ORDER BY resultat.classement ASC, resultat.gain_credit DESC');
        $req->bindParam(':id_tournoi', $id_tournoi, PDO::PARAM_INT);
        $req->execute();
        return $req->fetchAll();
    }

    public function selectHistoriqueJoueur($id_joueur)
    {
        $req = $this->bdd->prepare('SELECT resultat.*, tournoi.id AS id_tournoi, tournoi.nom AS tournoi_nom, tournoi.date_debut, jeu.nom AS jeu_nom FROM resultat INNER JOIN inscription ON resultat.id_inscription = inscription.id INNER JOIN tournoi ON inscription.id_tournoi = tournoi.id INNER JOIN jeu ON tournoi.id_jeu = jeu.id WHERE inscription.id_joueur = :id_joueur ORDER BY tournoi.date_debut DESC');
        $req->bindParam(':id_joueur', $id_joueur, PDO::PARAM_INT);
        $req->execute();
        return $req->fetchAll();
    }

    public function compterVictoiresJoueur($id_joueur)
    {
        $req = $this->bdd->prepare('SELECT COUNT(*) FROM resultat INNER JOIN inscription ON resultat.id_inscription = inscription.id WHERE inscription.id_joueur = :id_joueur AND resultat.classement = 1');
        $req->bindParam(':id_joueur', $id_joueur, PDO::PARAM_INT);
        $req->execute();
        return (int) $req->fetchColumn();
    }
}

