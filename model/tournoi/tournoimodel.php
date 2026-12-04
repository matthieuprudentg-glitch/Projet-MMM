<?php

class tournoi
{
    private $bdd;

    public function __construct($bdd)
    {
        $this->bdd = $bdd;
    }

    private function validertournoi($nb_place, $date_debut, $date_fin, $prix_acces, $cash_prize, $type_organisateur, $id_joueur_organisateur, $id_enseigne_organisatrice)
    {
        // filter_var verifie le type du nombre : INT pour un entier, FLOAT pour un decimal. Sinon ca renvoie false.
        $nb_place = filter_var($nb_place, FILTER_VALIDATE_INT);
        $prix_acces = filter_var($prix_acces, FILTER_VALIDATE_FLOAT);
        $cash_prize = filter_var($cash_prize, FILTER_VALIDATE_FLOAT);

        if ($nb_place === false || $nb_place <= 0) {
            return false;
        }
        if ($prix_acces === false || $prix_acces < 0) {
            return false;
        }
        if ($cash_prize === false || $cash_prize < 0) {
            return false;
        }

        // strtotime transforme la date en secondes pour la comparer. (string) met la valeur en texte.
        $debut = strtotime((string) $date_debut);
        $fin = strtotime((string) $date_fin);

        if ($debut === false || $fin === false) {
            return false;
        }
        // On remet la date au format SQL pour refuser un mauvais format ou une date impossible comme le 30 fevrier.
        if (date('Y-m-d H:i:s', $debut) !== $date_debut) {
            return false;
        }
        if (date('Y-m-d H:i:s', $fin) !== $date_fin) {
            return false;
        }
        if ($fin <= $debut) {
            return false;
        }

        if ($type_organisateur === 'joueur') {
            if ($id_enseigne_organisatrice !== null) {
                return false;
            }
            $id_organisateur = $id_joueur_organisateur;
        } elseif ($type_organisateur === 'enseigne') {
            if ($id_joueur_organisateur !== null) {
                return false;
            }
            $id_organisateur = $id_enseigne_organisatrice;
        } elseif ($type_organisateur === 'admin') {
            if ($id_joueur_organisateur !== null || $id_enseigne_organisatrice !== null) {
                return false;
            }
            return true;
        } else {
            return false;
        }

        $id_organisateur = filter_var($id_organisateur, FILTER_VALIDATE_INT);
        if ($id_organisateur === false || $id_organisateur <= 0) {
            return false;
        }

        return true;
    }

    public function ajoutertournoi($nom, $nb_place, $date_debut, $date_fin, $id_jeu, $description = null, $prix_acces = 0, $cash_prize = 0, $statut = null, $type_tournoi = null, $type_organisateur = null, $id_joueur_organisateur = null, $id_enseigne_organisatrice = null)
    {
        
        if ($id_joueur_organisateur === '') {
            $id_joueur_organisateur = null;
        }
        if ($id_enseigne_organisatrice === '') {
            $id_enseigne_organisatrice = null;
        }

        if (!$this->validertournoi($nb_place, $date_debut, $date_fin, $prix_acces, $cash_prize, $type_organisateur, $id_joueur_organisateur, $id_enseigne_organisatrice)) {
            return false;
        }


        $req = $this->bdd->prepare('INSERT INTO tournoi (nom, description, prix_acces, cash_prize, nb_place, date_debut, date_fin, statut, type_tournoi, type_organisateur, id_jeu, id_joueur_organisateur, id_enseigne_organisatrice) VALUES (:nom, :description, :prix_acces, :cash_prize, :nb_place, :date_debut, :date_fin, :statut, :type_tournoi, :type_organisateur, :id_jeu, :id_joueur_organisateur, :id_enseigne_organisatrice)');
        $req->bindParam(':nom', $nom);
        $req->bindParam(':description', $description);
        $req->bindParam(':prix_acces', $prix_acces);
        $req->bindParam(':cash_prize', $cash_prize);
        $req->bindParam(':nb_place', $nb_place);
        $req->bindParam(':date_debut', $date_debut);
        $req->bindParam(':date_fin', $date_fin);
        $req->bindParam(':statut', $statut);
        $req->bindParam(':type_tournoi', $type_tournoi);
        $req->bindParam(':type_organisateur', $type_organisateur);
        $req->bindParam(':id_jeu', $id_jeu);
        $req->bindParam(':id_joueur_organisateur', $id_joueur_organisateur);
        $req->bindParam(':id_enseigne_organisatrice', $id_enseigne_organisatrice);
        return $req->execute();
    }

    public function supprimertournoi($id)
    {
        $req = $this->bdd->prepare('DELETE FROM tournoi WHERE id = ?');
        return $req->execute([$id]);
    }

    public function updatetournoi($id, $nom, $nb_place, $date_debut, $date_fin, $id_jeu, $description, $prix_acces, $cash_prize, $statut, $type_tournoi, $type_organisateur, $id_joueur_organisateur, $id_enseigne_organisatrice)
    {
        
        if ($id_joueur_organisateur === '') {
            $id_joueur_organisateur = null;
        }
        if ($id_enseigne_organisatrice === '') {
            $id_enseigne_organisatrice = null;
        }

        if (!$this->validertournoi($nb_place, $date_debut, $date_fin, $prix_acces, $cash_prize, $type_organisateur, $id_joueur_organisateur, $id_enseigne_organisatrice)) {
            return false;
        }

        $req = $this->bdd->prepare('UPDATE tournoi SET nom = :nom, description = :description, prix_acces = :prix_acces, cash_prize = :cash_prize, nb_place = :nb_place, date_debut = :date_debut, date_fin = :date_fin, statut = :statut, type_tournoi = :type_tournoi, type_organisateur = :type_organisateur, id_jeu = :id_jeu, id_joueur_organisateur = :id_joueur_organisateur, id_enseigne_organisatrice = :id_enseigne_organisatrice WHERE id = :id');
        $req->bindParam(':nom', $nom);
        $req->bindParam(':description', $description);
        $req->bindParam(':prix_acces', $prix_acces);
        $req->bindParam(':cash_prize', $cash_prize);
        $req->bindParam(':nb_place', $nb_place);
        $req->bindParam(':date_debut', $date_debut);
        $req->bindParam(':date_fin', $date_fin);
        $req->bindParam(':statut', $statut);
        $req->bindParam(':type_tournoi', $type_tournoi);
        $req->bindParam(':type_organisateur', $type_organisateur);
        $req->bindParam(':id_jeu', $id_jeu);
        $req->bindParam(':id_joueur_organisateur', $id_joueur_organisateur);
        $req->bindParam(':id_enseigne_organisatrice', $id_enseigne_organisatrice);
        $req->bindParam(':id', $id);
        return $req->execute();
    }

    public function selectALLtournoi()
    {
        $req = $this->bdd->prepare('SELECT * FROM tournoi');
        $req->execute();
        return $req->fetchAll();
    }

    public function selecttournoi($id)
    {
        $req = $this->bdd->prepare('SELECT * FROM tournoi WHERE id = ?');
        $req->execute([$id]);
        return $req->fetch();
    }

    public function selectDetailTournoi($id)
    {
        $req = $this->bdd->prepare('SELECT tournoi.*, jeu.nom AS jeu_nom, jeu.categorie AS jeu_categorie, jeu.img_banniere AS jeu_banniere FROM tournoi INNER JOIN jeu ON tournoi.id_jeu = jeu.id WHERE tournoi.id = :id');
        $req->bindParam(':id', $id, PDO::PARAM_INT);
        $req->execute();
        return $req->fetch();
    }

    public function changerStatut($id, $statut)
    {
        $req = $this->bdd->prepare('UPDATE tournoi SET statut = :statut WHERE id = :id');
        $req->bindParam(':statut', $statut);
        $req->bindParam(':id', $id, PDO::PARAM_INT);
        return $req->execute();
    }

    public function estCreateur($tournoi, $role, $id_utilisateur)
    {
        if ($role === 'admin') {
            return true;
        }
        if ($role === 'joueur' && (int) $tournoi['id_joueur_organisateur'] === (int) $id_utilisateur) {
            return true;
        }
        if ($role === 'partenaire' && (int) $tournoi['id_enseigne_organisatrice'] === (int) $id_utilisateur) {
            return true;
        }
        return false;
    }

    public function peutModifier($tournoi, $role, $id_utilisateur)
    {
        if ($role === 'admin') {
            return true;
        }
        if ($tournoi['statut'] === 'termine') {
            return false;
        }
        return $this->estCreateur($tournoi, $role, $id_utilisateur);
    }

    public function calculerCagnotteMax($tournoi, $nb_inscrits)
    {
        $cagnotteInscriptions = $nb_inscrits * (float) $tournoi['prix_acces'];
        $cagnotteBase = (float) $tournoi['cash_prize'] + $cagnotteInscriptions;

        $pourcentageBonus = 5;
        if ($nb_inscrits >= 16) {
            $pourcentageBonus = 20;
        } elseif ($nb_inscrits >= 8) {
            $pourcentageBonus = 15;
        } elseif ($nb_inscrits >= 4) {
            $pourcentageBonus = 10;
        }

        $bonus = round($cagnotteBase * $pourcentageBonus / 100);
        $maxCredits = (int) floor($cagnotteBase + $bonus);

        return [
            'base' => (int) floor($cagnotteBase),
            'pourcentage' => $pourcentageBonus,
            'bonus' => (int) $bonus,
            'max' => $maxCredits,
        ];
    }

    public function selectCatalogue($jeu = '', $date = '', $statut = '', $prix_max = '')
    {
        $sql = 'SELECT tournoi.*, jeu.nom AS jeu_nom, jeu.categorie AS jeu_categorie, jeu.plateforme AS jeu_plateforme, jeu.img_banniere AS jeu_banniere, jeu.img_poster AS jeu_poster, (SELECT COUNT(*) FROM inscription WHERE inscription.id_tournoi = tournoi.id) AS nb_inscrits FROM tournoi INNER JOIN jeu ON tournoi.id_jeu = jeu.id WHERE 1=1';
        $params = [];

        if ($jeu !== '') {
            $sql .= ' AND (jeu.nom LIKE :jeu OR tournoi.nom LIKE :jeu)';
            $params[':jeu'] = '%' . $jeu . '%';
        }

        if ($date !== '') {
            $sql .= ' AND DATE(tournoi.date_debut) = :date';
            $params[':date'] = $date;
        }

        if ($statut !== '') {
            $sql .= ' AND tournoi.statut = :statut';
            $params[':statut'] = $statut;
        }

        if ($prix_max !== '' && is_numeric($prix_max)) {
            $sql .= ' AND tournoi.prix_acces <= :prix_max';
            $params[':prix_max'] = $prix_max;
        }

        $sql .= ' ORDER BY tournoi.date_debut ASC, tournoi.id DESC';

        $req = $this->bdd->prepare($sql);
        $req->execute($params);
        return $req->fetchAll();
    }

    public function selectDisponiblesAccueil($limite = 3)
    {
        $limite = (int) $limite;
        $sql = 'SELECT tournoi.*, jeu.nom AS jeu_nom, jeu.categorie AS jeu_categorie, jeu.img_banniere AS jeu_banniere, (SELECT COUNT(*) FROM inscription WHERE inscription.id_tournoi = tournoi.id) AS nb_inscrits FROM tournoi INNER JOIN jeu ON tournoi.id_jeu = jeu.id WHERE tournoi.statut = :statut AND tournoi.date_debut > NOW() HAVING nb_inscrits < tournoi.nb_place ORDER BY tournoi.date_debut ASC LIMIT ' . $limite;
        $req = $this->bdd->prepare($sql);
        $statut = 'ouvert';
        $req->bindParam(':statut', $statut);
        $req->execute();
        return $req->fetchAll();
    }

    public function selectByOrganisateur($role, $id_utilisateur)
    {
        if ($role === 'joueur') {
            $req = $this->bdd->prepare('SELECT tournoi.*, jeu.nom AS jeu_nom, (SELECT COUNT(*) FROM inscription WHERE inscription.id_tournoi = tournoi.id) AS nb_inscrits FROM tournoi INNER JOIN jeu ON tournoi.id_jeu = jeu.id WHERE tournoi.id_joueur_organisateur = :id ORDER BY tournoi.date_debut DESC');
            $req->bindParam(':id', $id_utilisateur, PDO::PARAM_INT);
            $req->execute();
            return $req->fetchAll();
        }

        if ($role === 'partenaire') {
            $req = $this->bdd->prepare('SELECT tournoi.*, jeu.nom AS jeu_nom, (SELECT COUNT(*) FROM inscription WHERE inscription.id_tournoi = tournoi.id) AS nb_inscrits FROM tournoi INNER JOIN jeu ON tournoi.id_jeu = jeu.id WHERE tournoi.id_enseigne_organisatrice = :id ORDER BY tournoi.date_debut DESC');
            $req->bindParam(':id', $id_utilisateur, PDO::PARAM_INT);
            $req->execute();
            return $req->fetchAll();
        }

        if ($role === 'admin') {
            $req = $this->bdd->prepare('SELECT tournoi.*, jeu.nom AS jeu_nom, (SELECT COUNT(*) FROM inscription WHERE inscription.id_tournoi = tournoi.id) AS nb_inscrits FROM tournoi INNER JOIN jeu ON tournoi.id_jeu = jeu.id WHERE tournoi.type_organisateur = :type ORDER BY tournoi.date_debut DESC');
            $type = 'admin';
            $req->bindParam(':type', $type);
            $req->execute();
            return $req->fetchAll();
        }

        return [];
    }
}
