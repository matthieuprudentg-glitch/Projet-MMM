<?php

class portefeuille
{
    private $bdd;

    public function __construct($bdd)
    {
        $this->bdd = $bdd;
    }

    public function ajouterportefeuille($date_creation, $id_joueur = null, $solde = 0, $id_enseigne = null)
    {
        $req = $this->bdd->prepare('INSERT INTO portefeuille (date_creation, solde, id_joueur, id_enseigne) VALUES (:date_creation, :solde, :id_joueur, :id_enseigne)');
        $req->bindParam(':date_creation', $date_creation);
        $req->bindParam(':solde', $solde);
        $req->bindParam(':id_joueur', $id_joueur);
        $req->bindParam(':id_enseigne', $id_enseigne);
        $req->execute();
        return $this->bdd->lastInsertId();
    }

    public function supprimerportefeuille($id)
    {
        $req = $this->bdd->prepare('DELETE FROM portefeuille WHERE id = ?');
        return $req->execute([$id]);
    }

    public function updateportefeuille($id, $date_creation, $id_joueur, $solde, $id_enseigne = null)
    {
        $req = $this->bdd->prepare('UPDATE portefeuille SET date_creation = :date_creation, solde = :solde, id_joueur = :id_joueur, id_enseigne = :id_enseigne WHERE id = :id');
        $req->bindParam(':date_creation', $date_creation);
        $req->bindParam(':solde', $solde);
        $req->bindParam(':id_joueur', $id_joueur);
        $req->bindParam(':id_enseigne', $id_enseigne);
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

    public function selectByJoueur($id_joueur)
    {
        $req = $this->bdd->prepare('SELECT * FROM portefeuille WHERE id_joueur = :id_joueur');
        $req->bindParam(':id_joueur', $id_joueur, PDO::PARAM_INT);
        $req->execute();
        return $req->fetch();
    }

    public function selectByEnseigne($id_enseigne)
    {
        $req = $this->bdd->prepare('SELECT * FROM portefeuille WHERE id_enseigne = :id_enseigne');
        $req->bindParam(':id_enseigne', $id_enseigne, PDO::PARAM_INT);
        $req->execute();
        return $req->fetch();
    }

    public function ajouterCredits($id_portefeuille, $montant)
    {
        $req = $this->bdd->prepare('UPDATE portefeuille SET solde = solde + :montant WHERE id = :id');
        $req->bindParam(':montant', $montant);
        $req->bindParam(':id', $id_portefeuille, PDO::PARAM_INT);
        return $req->execute();
    }

    public function obtenirOuCreerPourJoueur($id_joueur)
    {
        $portefeuille = $this->selectByJoueur($id_joueur);
        if ($portefeuille) {
            return $portefeuille;
        }

        $date_creation = date('Y-m-d H:i:s');
        $id_portefeuille = $this->ajouterportefeuille($date_creation, $id_joueur, 50, null);

        $req = $this->bdd->prepare('INSERT INTO mouvement_credit (type_mouvement, montant, description, source, date_mouvement, id_portefeuille) VALUES (:type_mouvement, :montant, :description, :source, :date_mouvement, :id_portefeuille)');
        $type = 'dotation';
        $montant = 50;
        $description = 'Crédits de bienvenue';
        $source = 'inscription';
        $req->bindParam(':type_mouvement', $type);
        $req->bindParam(':montant', $montant, PDO::PARAM_INT);
        $req->bindParam(':description', $description);
        $req->bindParam(':source', $source);
        $req->bindParam(':date_mouvement', $date_creation);
        $req->bindParam(':id_portefeuille', $id_portefeuille, PDO::PARAM_INT);
        $req->execute();

        return $this->selectportefeuille($id_portefeuille);
    }

    public function creerPourEnseigneValidee($id_enseigne)
    {
        $portefeuille = $this->selectByEnseigne($id_enseigne);
        if ($portefeuille) {
            return $portefeuille;
        }

        $date_creation = date('Y-m-d H:i:s');
        $id_portefeuille = $this->ajouterportefeuille($date_creation, null, 5000, $id_enseigne);

        $req = $this->bdd->prepare('INSERT INTO mouvement_credit (type_mouvement, montant, description, source, date_mouvement, id_portefeuille) VALUES (:type_mouvement, :montant, :description, :source, :date_mouvement, :id_portefeuille)');
        $type = 'dotation';
        $montant = 5000;
        $description = 'Dotation partenaire validé';
        $source = 'validation_partenaire';
        $req->bindParam(':type_mouvement', $type);
        $req->bindParam(':montant', $montant, PDO::PARAM_INT);
        $req->bindParam(':description', $description);
        $req->bindParam(':source', $source);
        $req->bindParam(':date_mouvement', $date_creation);
        $req->bindParam(':id_portefeuille', $id_portefeuille, PDO::PARAM_INT);
        $req->execute();

        return $this->selectportefeuille($id_portefeuille);
    }
}
?>
