<?php

class enseigne
{
    private $bdd;

    public function __construct($bdd)
    {
        $this->bdd = $bdd;
    }

    public function ajouterenseigne($nom, $email, $mdp, $logo = null, $statut_compte = 'en attente', $description = null, $cgu = 0)
    {
        $mdp = password_hash($mdp, PASSWORD_DEFAULT);

        $req = $this->bdd->prepare('INSERT INTO enseigne (nom, email, mdp, logo, statut_compte, description, cgu) VALUES (:nom, :email, :mdp, :logo, :statut_compte, :description, :cgu)');
        $req->bindParam(':nom', $nom);
        $req->bindParam(':email', $email);
        $req->bindParam(':mdp', $mdp);
        $req->bindParam(':logo', $logo);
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

    public function updateenseigne($id, $nom, $email, $mdp, $logo, $statut_compte, $description)
    {
        
        if ($mdp !== null && $mdp !== '') {
            $mdp = password_hash($mdp, PASSWORD_DEFAULT);
        } else {
            $mdp = null;
        }

        // COALESCE garde l'ancien mdp si :mdp vaut null, donc si on met pas de nouveau mdp.
        $req = $this->bdd->prepare('UPDATE enseigne SET nom = :nom, email = :email, mdp = COALESCE(:mdp, mdp), logo = :logo, statut_compte = :statut_compte, description = :description WHERE id = :id');
        $req->bindParam(':nom', $nom);
        $req->bindParam(':email', $email);
        $req->bindParam(':mdp', $mdp);
        $req->bindParam(':logo', $logo);
        $req->bindParam(':statut_compte', $statut_compte);
        $req->bindParam(':description', $description);
        $req->bindParam(':id', $id, PDO::PARAM_INT);
        return $req->execute();
    }

    public function selectALLenseigne()
    {
        $req = $this->bdd->prepare('SELECT * FROM enseigne');
        $req->execute();
        return $req->fetchAll();
    }

    public function selectenseigne($id)
    {
        $req = $this->bdd->prepare('SELECT * FROM enseigne WHERE id = ?');
        $req->execute([$id]);
        return $req->fetch();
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
