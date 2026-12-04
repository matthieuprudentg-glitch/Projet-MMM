<?php

class enseigne
{
    private $bdd;

    public function __construct($bdd)
    {
        $this->bdd = $bdd;
    }

    public function ajouterenseigne($nom, $email, $mdp, $logo = null, $statut_compte = 'en attente', $description = null, $cgu = 0, $categorie = 'sponsor')
    {
        $mdp = password_hash($mdp, PASSWORD_DEFAULT);

        $req = $this->bdd->prepare('INSERT INTO enseigne (nom, email, mdp, logo, categorie, statut_compte, description, cgu) VALUES (:nom, :email, :mdp, :logo, :categorie, :statut_compte, :description, :cgu)');
        $req->bindParam(':nom', $nom);
        $req->bindParam(':email', $email);
        $req->bindParam(':mdp', $mdp);
        $req->bindParam(':logo', $logo);
        $req->bindParam(':categorie', $categorie);
        $req->bindParam(':statut_compte', $statut_compte);
        $req->bindParam(':description', $description);
        $req->bindParam(':cgu', $cgu, PDO::PARAM_INT);
        return $req->execute();
    }

    public function supprimerenseigne($id)
    {
        $req = $this->bdd->prepare('DELETE FROM enseigne WHERE id = ?');
        return $req->execute([$id]);
    }

    public function updateenseigne($id, $nom, $email, $mdp, $logo, $statut_compte, $description, $categorie = 'sponsor')
    {
        if ($mdp !== null && $mdp !== '') {
            $mdp = password_hash($mdp, PASSWORD_DEFAULT);
        } else {
            $mdp = null;
        }

        $req = $this->bdd->prepare('UPDATE enseigne SET nom = :nom, email = :email, mdp = COALESCE(:mdp, mdp), logo = :logo, categorie = :categorie, statut_compte = :statut_compte, description = :description WHERE id = :id');
        $req->bindParam(':nom', $nom);
        $req->bindParam(':email', $email);
        $req->bindParam(':mdp', $mdp);
        $req->bindParam(':logo', $logo);
        $req->bindParam(':categorie', $categorie);
        $req->bindParam(':statut_compte', $statut_compte);
        $req->bindParam(':description', $description);
        $req->bindParam(':id', $id, PDO::PARAM_INT);
        return $req->execute();
    }

    public function selectALLenseigne()
    {
        $req = $this->bdd->prepare('SELECT * FROM enseigne ORDER BY id DESC');
        $req->execute();
        return $req->fetchAll();
    }

    public function selectenseigne($id)
    {
        $req = $this->bdd->prepare('SELECT * FROM enseigne WHERE id = ?');
        $req->execute([$id]);
        return $req->fetch();
    }

    public function selectAcceptees($categorie = null)
    {
        if ($categorie !== null && $categorie !== '') {
            $req = $this->bdd->prepare('SELECT * FROM enseigne WHERE statut_compte = :statut AND categorie = :categorie ORDER BY nom ASC');
            $statut = 'accepte';
            $req->bindParam(':statut', $statut);
            $req->bindParam(':categorie', $categorie);
            $req->execute();
            return $req->fetchAll();
        }

        $req = $this->bdd->prepare('SELECT * FROM enseigne WHERE statut_compte = :statut ORDER BY nom ASC');
        $statut = 'accepte';
        $req->bindParam(':statut', $statut);
        $req->execute();
        return $req->fetchAll();
    }

    public function selectEnAttente()
    {
        $req = $this->bdd->prepare('SELECT * FROM enseigne WHERE statut_compte = :statut ORDER BY id DESC');
        $statut = 'en attente';
        $req->bindParam(':statut', $statut);
        $req->execute();
        return $req->fetchAll();
    }

    public function selectCategories()
    {
        $req = $this->bdd->prepare('SELECT DISTINCT categorie FROM enseigne WHERE statut_compte = :statut ORDER BY categorie ASC'); /*DISTINCT parce qu'on retrouvera un doublon sinon de catégorie*/
        $statut = 'accepte';
        $req->bindParam(':statut', $statut);
        $req->execute();
        return $req->fetchAll(PDO::FETCH_COLUMN);
    }

    public function changerStatut($id, $statut)
    {
        $req = $this->bdd->prepare('UPDATE enseigne SET statut_compte = :statut WHERE id = :id');
        $req->bindParam(':statut', $statut);
        $req->bindParam(':id', $id, PDO::PARAM_INT);
        return $req->execute();
    }

    public function modifierProfil($id, $description, $categorie, $logo = null)
    {
        $req = $this->bdd->prepare('UPDATE enseigne SET description = :description, categorie = :categorie, logo = COALESCE(:logo, logo) WHERE id = :id');
        $req->bindParam(':description', $description);
        $req->bindParam(':categorie', $categorie);
        $req->bindParam(':logo', $logo);
        $req->bindParam(':id', $id, PDO::PARAM_INT);
        return $req->execute();
    }

    public function connecter($email, $mdp)
    {
        $req = $this->bdd->prepare('SELECT * FROM enseigne WHERE email = :email');
        $req->bindParam(':email', $email);
        $req->execute();
        $enseigne = $req->fetch();

        if (!$enseigne) {
            return false;
        }

        if (!password_verify($mdp, $enseigne['mdp'])) {
            return false;
        }

        return $enseigne;
    }

    public function emailExiste($email)
    {
        $req = $this->bdd->prepare('SELECT id FROM enseigne WHERE email = :email');
        $req->bindParam(':email', $email);
        $req->execute();
        return $req->fetch() !== false;
    }
}
?>
