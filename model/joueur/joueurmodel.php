<?php

class joueur
{
    private $bdd;

    public function __construct($bdd)
    {
        $this->bdd = $bdd;
    }

    
    public function ajouterjoueur($nom, $prenom, $pseudo, $email, $mdp, $type, $date_creation, $statut_verification = 0, $date_verification = null)
    {
        // password_hash transforme le mdp en hash pour pas le stocker en clair dans la bdd.
        $mdp = password_hash($mdp, PASSWORD_DEFAULT);

        $req = $this->bdd->prepare('INSERT INTO joueur (nom, prenom, pseudo, email, mdp, type, date_creation, statut_verification, date_verification) VALUES (:nom, :prenom, :pseudo, :email, :mdp, :type, :date_creation, :statut_verification, :date_verification)');
        $req->bindParam(':nom', $nom);
        $req->bindParam(':prenom', $prenom);
        $req->bindParam(':pseudo', $pseudo);
        $req->bindParam(':email', $email);
        $req->bindParam(':mdp', $mdp);
        $req->bindParam(':type', $type);
        $req->bindParam(':date_creation', $date_creation);
        $req->bindParam(':statut_verification', $statut_verification, PDO::PARAM_INT);
        $req->bindParam(':date_verification', $date_verification);
        return $req->execute();
    }

    public function supprimerjoueur($id)
    {
        $req = $this->bdd->prepare('DELETE FROM joueur WHERE id = ?');
        return $req->execute([$id]);
    }

   
    public function updatejoueur($id, $nom, $prenom, $pseudo, $email, $mdp, $type, $statut_verification, $date_verification)
    {
        if ($mdp !== null && $mdp !== '') {
            $mdp = password_hash($mdp, PASSWORD_DEFAULT);
        } else {
            $mdp = null;
        }

        // COALESCE garde l'ancien mdp si :mdp vaut null, donc si on met pas de nouveau mdp.
        $req = $this->bdd->prepare('UPDATE joueur SET nom = :nom, prenom = :prenom, pseudo = :pseudo, email = :email, mdp = COALESCE(:mdp, mdp), type = :type, statut_verification = :statut_verification, date_verification = :date_verification WHERE id = :id');
        $req->bindParam(':nom', $nom);
        $req->bindParam(':prenom', $prenom);
        $req->bindParam(':pseudo', $pseudo);
        $req->bindParam(':email', $email);
        $req->bindParam(':mdp', $mdp);
        $req->bindParam(':type', $type);
        $req->bindParam(':statut_verification', $statut_verification, PDO::PARAM_INT);
        $req->bindParam(':date_verification', $date_verification);
        $req->bindParam(':id', $id, PDO::PARAM_INT);
        return $req->execute();
    }

    public function selectALLjoueur()
    {
        $req = $this->bdd->prepare('SELECT * FROM joueur');
        $req->execute();
        return $req->fetchAll();
    }

    public function selectjoueur($id)
    {
        $req = $this->bdd->prepare('SELECT * FROM joueur WHERE id = ?');
        $req->execute([$id]);
        return $req->fetch();
    }
}
