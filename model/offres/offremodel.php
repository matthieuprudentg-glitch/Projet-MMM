<?php

class offre
{
    private $bdd;

    public function __construct($bdd)
    {
        $this->bdd = $bdd;
    }

    public function selectALLoffres()
    {
        $req = $this->bdd->prepare('SELECT * FROM offres ORDER BY prix ASC');
        $req->execute();
        return $req->fetchAll();
    }

    public function selectoffre($id)
    {
        $req = $this->bdd->prepare('SELECT * FROM offres WHERE id = :id');
        $req->bindParam(':id', $id, PDO::PARAM_INT);
        $req->execute();
        return $req->fetch();
    }

    public function ajouteroffre($nom, $credits, $prix, $populaire = 0)
    {
        $req = $this->bdd->prepare('INSERT INTO offres (nom, credits, prix, populaire) VALUES (:nom, :credits, :prix, :populaire)');
        $req->bindParam(':nom', $nom);
        $req->bindParam(':credits', $credits, PDO::PARAM_INT);
        $req->bindParam(':prix', $prix);
        $req->bindParam(':populaire', $populaire, PDO::PARAM_INT);
        return $req->execute();
    }

    public function updateoffre($id, $nom, $credits, $prix, $populaire)
    {
        $req = $this->bdd->prepare('UPDATE offres SET nom = :nom, credits = :credits, prix = :prix, populaire = :populaire WHERE id = :id');
        $req->bindParam(':nom', $nom);
        $req->bindParam(':credits', $credits, PDO::PARAM_INT);
        $req->bindParam(':prix', $prix);
        $req->bindParam(':populaire', $populaire, PDO::PARAM_INT);
        $req->bindParam(':id', $id, PDO::PARAM_INT);
        return $req->execute();
    }

    public function supprimeroffre($id)
    {
        $req = $this->bdd->prepare('DELETE FROM offres WHERE id = ?');
        return $req->execute([$id]);
    }

    public function selectOffreParDefaut($pack_id = 0)
    {
        if ($pack_id > 0) {
            $offre = $this->selectoffre($pack_id);
            if ($offre) {
                return $offre;
            }
        }

        $req = $this->bdd->prepare('SELECT * FROM offres WHERE populaire = 1 LIMIT 1');
        $req->execute();
        $offre = $req->fetch();

        if ($offre) {
            return $offre;
        }

        $req = $this->bdd->prepare('SELECT * FROM offres ORDER BY prix ASC LIMIT 1');
        $req->execute();
        return $req->fetch();
    }
}
?>
