<?php

class joueur
{
    private $bdd;

    public function __construct($bdd)
    {
        $this->bdd = $bdd;
    }

    
    public function ajouterjoueur($nom, $prenom, $pseudo, $email, $mdp, $professionnel, $date_creation, $statut_verification = 0, $date_verification = null, $cgu = 0)
    {
        $mdp = password_hash($mdp, PASSWORD_DEFAULT);

        $req = $this->bdd->prepare('INSERT INTO joueur (nom, prenom, pseudo, email, mdp, professionnel, date_creation, statut_verification, date_verification, cgu) VALUES (:nom, :prenom, :pseudo, :email, :mdp, :professionnel, :date_creation, :statut_verification, :date_verification, :cgu)');
        $req->bindParam(':nom', $nom);
        $req->bindParam(':prenom', $prenom);
        $req->bindParam(':pseudo', $pseudo);
        $req->bindParam(':email', $email);
        $req->bindParam(':mdp', $mdp);
        $req->bindParam(':professionnel', $professionnel);
        $req->bindParam(':date_creation', $date_creation);
        $req->bindParam(':statut_verification', $statut_verification, PDO::PARAM_INT);
        $req->bindParam(':date_verification', $date_verification);
        $req->bindParam(':cgu', $cgu, PDO::PARAM_INT);
        return $req->execute();
    }

    public function supprimerjoueur($id)
    {
        $req = $this->bdd->prepare('DELETE FROM joueur WHERE id = ?');
        return $req->execute([$id]);
    }

   
    public function updatejoueur($id, $nom, $prenom, $pseudo, $email, $mdp, $professionnel, $statut_verification, $date_verification)
    {
        if ($mdp !== null && $mdp !== '') {
            $mdp = password_hash($mdp, PASSWORD_DEFAULT);
        } else {
            $mdp = null;
        }

        $req = $this->bdd->prepare('UPDATE joueur SET nom = :nom, prenom = :prenom, pseudo = :pseudo, email = :email, mdp = COALESCE(:mdp, mdp), professionnel = :professionnel, statut_verification = :statut_verification, date_verification = :date_verification WHERE id = :id');
        $req->bindParam(':nom', $nom);
        $req->bindParam(':prenom', $prenom);
        $req->bindParam(':pseudo', $pseudo);
        $req->bindParam(':email', $email);
        $req->bindParam(':mdp', $mdp);
        $req->bindParam(':professionnel', $professionnel);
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

    public function connecter($email, $mdp)
    {
        $req = $this->bdd->prepare('SELECT * FROM joueur WHERE email = :email');
        $req->bindParam(':email', $email);
        $req->execute();
        $joueur = $req->fetch();

        if (!$joueur) {
            return false;
        }

        if (!password_verify($mdp, $joueur['mdp'])) {
            return false;
        }

        return $joueur;
    }

    public function emailExiste($email)
    {
        $req = $this->bdd->prepare('SELECT id FROM joueur WHERE email = :email');
        $req->bindParam(':email', $email);
        $req->execute();
        return $req->fetch() !== false;
    }

    public function pseudoExiste($pseudo)
    {
        $req = $this->bdd->prepare('SELECT id FROM joueur WHERE pseudo = :pseudo');
        $req->bindParam(':pseudo', $pseudo);
        $req->execute();
        return $req->fetch() !== false;
    }
}
