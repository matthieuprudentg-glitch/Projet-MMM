<?php

class jeu
{
    private $bdd;

    public function __construct($bdd)
    {
        $this->bdd = $bdd;
    }

    public function ajouterjeu($nom, $categorie = null, $description = null, $version = null, $img_logo = null, $img_poster = null, $img_banniere = null, $plateforme = null)
    {
        $req = $this->bdd->prepare('INSERT INTO jeu (nom, categorie, description, version, img_logo, img_poster, img_banniere, plateforme) VALUES (:nom, :categorie, :description, :version, :img_logo, :img_poster, :img_banniere, :plateforme)');
        $req->bindParam(':nom', $nom);
        $req->bindParam(':categorie', $categorie);
        $req->bindParam(':description', $description);
        $req->bindParam(':version', $version);
        $req->bindParam(':img_logo', $img_logo);
        $req->bindParam(':img_poster', $img_poster);
        $req->bindParam(':img_banniere', $img_banniere);
        $req->bindParam(':plateforme', $plateforme);
        return $req->execute();
    }

    public function supprimerjeu($id)
    {
        $req = $this->bdd->prepare('DELETE FROM jeu WHERE id = ?');
        return $req->execute([$id]);
    }

    public function updatejeu($id, $nom, $categorie, $description, $version, $img_logo, $img_poster, $img_banniere, $plateforme)
    {
        $req = $this->bdd->prepare('UPDATE jeu SET nom = :nom, categorie = :categorie, description = :description, version = :version, img_logo = :img_logo, img_poster = :img_poster, img_banniere = :img_banniere, plateforme = :plateforme WHERE id = :id');
        $req->bindParam(':nom', $nom);
        $req->bindParam(':categorie', $categorie);
        $req->bindParam(':description', $description);
        $req->bindParam(':version', $version);
        $req->bindParam(':img_logo', $img_logo);
        $req->bindParam(':img_poster', $img_poster);
        $req->bindParam(':img_banniere', $img_banniere);
        $req->bindParam(':plateforme', $plateforme);
        $req->bindParam(':id', $id);
        return $req->execute();
    }

    public function selectALLjeu()
    {
        $req = $this->bdd->prepare('SELECT * FROM jeu');
        $req->execute();
        return $req->fetchAll();
    }

    public function selectjeu($id)
    {
        $req = $this->bdd->prepare('SELECT * FROM jeu WHERE id = ?');
        $req->execute([$id]);
        return $req->fetch();
    }

    public function selectByNom($nom) 
    {
        $req = $this->bdd->prepare('SELECT * FROM jeu WHERE LOWER(nom) = LOWER(:nom) LIMIT 1'); /*Évite les doublons*/
        $req->bindParam(':nom', $nom);
        $req->execute();
        return $req->fetch();
    }

    public function rechercherParNom($terme)
    {
        $req = $this->bdd->prepare('SELECT * FROM jeu WHERE nom LIKE :terme ORDER BY nom ASC LIMIT 6');
        $recherche = '%' . $terme . '%';
        $req->bindParam(':terme', $recherche);
        $req->execute();
        return $req->fetchAll();
    }
}
