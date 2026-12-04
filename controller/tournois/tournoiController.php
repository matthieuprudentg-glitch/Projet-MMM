<?php
session_start();

include('../../model/jeu/jeumodel.php');
include('../../model/tournoi/tournoimodel.php');
include('../../model/enseigne/enseignemodel.php');
include('../../model/inscription/inscriptionmodel.php');
include('../../model/portefeuille/portefeuillemodel.php');
include('../../model/mouvement_credit/mouvementcreditmodel.php');
include('../../model/resultat/resultatmodel.php');
include('../../bdd/bdd.php');

class TournoiController
{
    private $bdd;
    private $jeuModel;
    private $tournoiModel;
    private $enseigneModel;
    private $inscriptionModel;
    private $portefeuilleModel;
    private $mouvementModel;
    private $resultatModel;

    public function __construct($bdd)
    {
        $this->bdd = $bdd;
        $this->jeuModel = new jeu($bdd);
        $this->tournoiModel = new tournoi($bdd);
        $this->enseigneModel = new enseigne($bdd);
        $this->inscriptionModel = new inscription($bdd);
        $this->portefeuilleModel = new portefeuille($bdd);
        $this->mouvementModel = new mouvement_credit($bdd);
        $this->resultatModel = new resultat($bdd);
    }

    public function creer()
    {
        if (!isset($_SESSION['user_id'])) {
            header('location: ../../index.php?page=connexion');
            exit;
        }

        $nom = isset($_POST['nom']) ? trim($_POST['nom']) : '';
        $description = isset($_POST['description']) ? trim($_POST['description']) : '';
        $nb_place = isset($_POST['nb_place']) ? (int) $_POST['nb_place'] : 0;
        $prix_acces = isset($_POST['prix_acces']) ? (float) $_POST['prix_acces'] : 0;
        $cash_prize = isset($_POST['cash_prize']) ? (float) $_POST['cash_prize'] : 0;
        $date_debut_brute = isset($_POST['date_debut']) ? $_POST['date_debut'] : '';
        $date_fin_brute = isset($_POST['date_fin']) ? $_POST['date_fin'] : '';
        $type_tournoi = isset($_POST['type_tournoi']) ? trim($_POST['type_tournoi']) : 'Elimination directe';

        if (empty($nom)) {
            $_SESSION['erreur_tournoi'] = 'Veuillez indiquer le nom du tournoi.';
            header('location: ../../index.php?page=creer_tournoi');
            exit;
        }

        if ($nb_place <= 0) {
            $_SESSION['erreur_tournoi'] = 'Le nombre de places doit être supérieur à 0.';
            header('location: ../../index.php?page=creer_tournoi');
            exit;
        }

        if ($prix_acces < 0) {
            $_SESSION['erreur_tournoi'] = 'Le prix d\'accès ne peut pas être négatif.';
            header('location: ../../index.php?page=creer_tournoi');
            exit;
        }

        if ($cash_prize < 0) {
            $_SESSION['erreur_tournoi'] = 'Le cashprize ne peut pas être négatif.';
            header('location: ../../index.php?page=creer_tournoi');
            exit;
        }

        $obj_debut = DateTime::createFromFormat('Y-m-d\TH:i', $date_debut_brute);
        $obj_fin = DateTime::createFromFormat('Y-m-d\TH:i', $date_fin_brute);

        if (!$obj_debut || $obj_debut->format('Y-m-d\TH:i') !== $date_debut_brute) {
            $_SESSION['erreur_tournoi'] = 'La date de début est invalide.';
            header('location: ../../index.php?page=creer_tournoi');
            exit;
        }

        if (!$obj_fin || $obj_fin->format('Y-m-d\TH:i') !== $date_fin_brute) {
            $_SESSION['erreur_tournoi'] = 'La date de fin est invalide.';
            header('location: ../../index.php?page=creer_tournoi');
            exit;
        }

        $ts_debut = $obj_debut->getTimestamp();
        $ts_fin = $obj_fin->getTimestamp();

        if ($ts_debut < time()) {
            $_SESSION['erreur_tournoi'] = 'La date de début ne peut pas être dans le passé.';
            header('location: ../../index.php?page=creer_tournoi');
            exit;
        }

        if ((int) date('Y', $ts_fin) > 2100) {
            $_SESSION['erreur_tournoi'] = 'La date de fin est trop éloignée.';
            header('location: ../../index.php?page=creer_tournoi');
            exit;
        }

        if ($ts_fin <= $ts_debut) {
            $_SESSION['erreur_tournoi'] = 'La date de fin doit être après la date de début.';
            header('location: ../../index.php?page=creer_tournoi');
            exit;
        }

        $date_debut = date('Y-m-d H:i:s', $ts_debut);
        $date_fin = date('Y-m-d H:i:s', $ts_fin);

        $peutEvenementSpecial = false;
        $enseigneCreateur = null;
        $role = $_SESSION['user_role'];

        if ($role === 'admin') {
            $peutEvenementSpecial = true;
        } elseif ($role === 'partenaire') {
            $enseigneCreateur = $this->enseigneModel->selectenseigne($_SESSION['user_id']);
            if ($enseigneCreateur && $enseigneCreateur['statut_compte'] === 'refuse') {
                $_SESSION['erreur_tournoi'] = 'Votre compte partenaire a été refusé.';
                header('location: ../../index.php?page=creer_tournoi');
                exit;
            }
            if ($enseigneCreateur && $enseigneCreateur['statut_compte'] === 'accepte') {
                $peutEvenementSpecial = true;
            }
        }

        if (!$peutEvenementSpecial && $prix_acces > 200) {
            $_SESSION['erreur_tournoi'] = 'Seuls les admins et partenaires validés peuvent fixer un prix supérieur à 200 crédits.';
            header('location: ../../index.php?page=creer_tournoi');
            exit;
        }

        if (!$peutEvenementSpecial && $cash_prize > 0) {
            $_SESSION['erreur_tournoi'] = 'Seuls les admins et partenaires validés peuvent ajouter un cashprize.';
            header('location: ../../index.php?page=creer_tournoi');
            exit;
        }

        $jeu_id_existant = isset($_POST['jeu_id_existant']) ? (int) $_POST['jeu_id_existant'] : 0;
        $jeu_nom = isset($_POST['jeu_nom']) ? trim($_POST['jeu_nom']) : '';
        $jeu_categorie = isset($_POST['jeu_categorie']) ? trim($_POST['jeu_categorie']) : null;
        $jeu_plateforme = isset($_POST['jeu_plateforme']) ? trim($_POST['jeu_plateforme']) : null;
        $jeu_version = isset($_POST['jeu_version']) ? trim($_POST['jeu_version']) : null;
        $jeu_img_poster = isset($_POST['jeu_img_poster']) ? trim($_POST['jeu_img_poster']) : null;
        $jeu_img_banniere = isset($_POST['jeu_img_banniere']) ? trim($_POST['jeu_img_banniere']) : null;

        $id_jeu = 0;

        if ($jeu_id_existant > 0) {
            $jeuTrouve = $this->jeuModel->selectjeu($jeu_id_existant);
            if ($jeuTrouve) {
                $id_jeu = (int) $jeuTrouve['id'];
            }
        }

        if ($id_jeu === 0) {
            if (empty($jeu_nom)) {
                $_SESSION['erreur_tournoi'] = 'Veuillez rechercher et sélectionner un jeu.';
                header('location: ../../index.php?page=creer_tournoi');
                exit;
            }

            $jeuDejaEnBdd = $this->jeuModel->selectByNom($jeu_nom);
            if ($jeuDejaEnBdd) {
                $id_jeu = (int) $jeuDejaEnBdd['id'];
            } else {
                if ($jeu_categorie === '') {
                    $jeu_categorie = null;
                }
                if ($jeu_plateforme === '') {
                    $jeu_plateforme = null;
                }
                if ($jeu_version === '') {
                    $jeu_version = null;
                }
                if ($jeu_img_poster === '') {
                    $jeu_img_poster = null;
                }
                if ($jeu_img_banniere === '') {
                    $jeu_img_banniere = null;
                }

                $this->jeuModel->ajouterjeu($jeu_nom, $jeu_categorie, null, $jeu_version, null, $jeu_img_poster, $jeu_img_banniere, $jeu_plateforme);
                $id_jeu = (int) $this->bdd->lastInsertId();
            }
        }

        if ($description === '') {
            $description = null;
        }

        $type_organisateur = 'joueur';
        $id_joueur_org = null;
        $id_enseigne_org = null;

        if ($role === 'joueur') {
            $type_organisateur = 'joueur';
            $id_joueur_org = $_SESSION['user_id'];
        } elseif ($role === 'partenaire') {
            $type_organisateur = 'enseigne';
            $id_enseigne_org = $_SESSION['user_id'];
        } elseif ($role === 'admin') {
            $type_organisateur = 'admin';
        }

        $portefeuilleCreateur = null;
        $coutCreation = 25;
        $coutTotalCreateur = 0;

        if ($role === 'joueur') {
            $portefeuilleCreateur = $this->portefeuilleModel->obtenirOuCreerPourJoueur($_SESSION['user_id']);
            $coutTotalCreateur = $coutCreation;
            if ((float) $portefeuilleCreateur['solde'] < $coutTotalCreateur) {
                $_SESSION['erreur_tournoi'] = 'Vous devez disposer d\'au moins 25 crédits pour créer un tournoi.';
                header('location: ../../index.php?page=creer_tournoi');
                exit;
            }
        } elseif ($role === 'partenaire' && $peutEvenementSpecial) {
            $portefeuilleCreateur = $this->portefeuilleModel->selectByEnseigne($_SESSION['user_id']);
            $coutTotalCreateur = $coutCreation + $cash_prize;
            if (!$portefeuilleCreateur || (float) $portefeuilleCreateur['solde'] < $coutTotalCreateur) {
                $_SESSION['erreur_tournoi'] = 'Solde insuffisant : il faut ' . (int) $coutTotalCreateur . ' crédits (25 de création + cashprize).';
                header('location: ../../index.php?page=creer_tournoi');
                exit;
            }
        }

        $resultat = $this->tournoiModel->ajoutertournoi(
            $nom,
            $nb_place,
            $date_debut,
            $date_fin,
            $id_jeu,
            $description,
            $prix_acces,
            $cash_prize,
            'ouvert',
            $type_tournoi,
            $type_organisateur,
            $id_joueur_org,
            $id_enseigne_org
        );

        if ($resultat) {
            if ($portefeuilleCreateur && $coutTotalCreateur > 0) {
                $date_now = date('Y-m-d H:i:s');
                $this->portefeuilleModel->ajouterCredits($portefeuilleCreateur['id'], -$coutCreation);
                $descCreation = 'Création du tournoi ' . $nom;
                $this->mouvementModel->ajoutermouvement('creation', -$coutCreation, $descCreation, 'creation_tournoi', $date_now, $portefeuilleCreateur['id']);

                if ($role === 'partenaire' && $cash_prize > 0) {
                    $this->portefeuilleModel->ajouterCredits($portefeuilleCreateur['id'], -$cash_prize);
                    $descCashprize = 'Cashprize du tournoi ' . $nom;
                    $this->mouvementModel->ajoutermouvement('creation', -(int) $cash_prize, $descCashprize, 'cashprize_tournoi', $date_now, $portefeuilleCreateur['id']);
                }
            }
            $_SESSION['succes_tournoi'] = 'Tournoi créé avec succès.';
            header('location: ../../index.php?page=tournois');
            exit;
        }

        $_SESSION['erreur_tournoi'] = 'Impossible de créer le tournoi. Vérifiez vos informations.';
        header('location: ../../index.php?page=creer_tournoi');
        exit;
    }

    public function inscrire()
    {
        if (!isset($_SESSION['user_id'])) {
            header('location: ../../index.php?page=connexion');
            exit;
        }

        if ($_SESSION['user_role'] !== 'joueur') {
            $_SESSION['erreur_tournoi'] = 'Seuls les joueurs peuvent rejoindre un tournoi.';
            header('location: ../../index.php?page=tournois');
            exit;
        }

        $id_tournoi = isset($_POST['id_tournoi']) ? (int) $_POST['id_tournoi'] : 0;
        $tournoi = $this->tournoiModel->selecttournoi($id_tournoi);

        if (!$tournoi) {
            $_SESSION['erreur_tournoi'] = 'Tournoi introuvable.';
            header('location: ../../index.php?page=tournois');
            exit;
        }

        if ($tournoi['statut'] === 'termine') {
            $_SESSION['erreur_tournoi'] = 'Ce tournoi est déjà terminé.';
            header('location: ../../index.php?page=tournois');
            exit;
        }

        if (strtotime($tournoi['date_debut']) <= time()) {
            $_SESSION['erreur_tournoi'] = 'Ce tournoi a déjà commencé.';
            header('location: ../../index.php?page=tournois');
            exit;
        }

        if ($this->inscriptionModel->estInscrit($_SESSION['user_id'], $id_tournoi)) {
            $_SESSION['erreur_tournoi'] = 'Vous êtes déjà inscrit à ce tournoi.';
            header('location: ../../index.php?page=tournois');
            exit;
        }

        $portefeuille = $this->portefeuilleModel->obtenirOuCreerPourJoueur($_SESSION['user_id']);
        $prix = (float) $tournoi['prix_acces'];

        if ((float) $portefeuille['solde'] < $prix) {
            $_SESSION['erreur_tournoi'] = 'Solde de crédits insuffisant pour rejoindre ce tournoi.';
            header('location: ../../index.php?page=tournois');
            exit;
        }

        $date_inscription = date('Y-m-d H:i:s');

        try {
            $this->bdd->beginTransaction();

            $ok = $this->inscriptionModel->ajouterinscription($_SESSION['user_id'], $id_tournoi, $date_inscription);
            if (!$ok) {
                $this->bdd->rollBack();
                $_SESSION['erreur_tournoi'] = 'Inscription impossible (tournoi complet, commencé ou erreur).';
                header('location: ../../index.php?page=tournois');
                exit;
            }

            $id_inscription = (int) $this->bdd->lastInsertId();
            if ($id_inscription === 0) {
                $id_inscription = null;
            }

            if ($prix > 0) {
                $debitOk = $this->portefeuilleModel->ajouterCredits($portefeuille['id'], -$prix);
                if (!$debitOk) {
                    $this->bdd->rollBack();
                    $_SESSION['erreur_tournoi'] = 'Erreur lors du débit des crédits.';
                    header('location: ../../index.php?page=tournois');
                    exit;
                }
                $description = 'Inscription ' . $tournoi['nom'];
                $this->mouvementModel->ajoutermouvement('inscription', -(int) $prix, $description, 'tournoi', $date_inscription, $portefeuille['id'], null, null, $id_inscription);
            }

            $this->bdd->commit();
        } catch (Throwable $e) {
            if ($this->bdd->inTransaction()) {
                $this->bdd->rollBack();
            }
            $_SESSION['erreur_tournoi'] = 'Impossible de finaliser l\'inscription.';
            header('location: ../../index.php?page=tournois');
            exit;
        }

        $_SESSION['succes_tournoi'] = 'Inscription au tournoi confirmée.';
        header('location: ../../index.php?page=tournois');
        exit;
    }

    public function enregistrerResultats()
    {
        if (!isset($_SESSION['user_id'])) {
            header('location: ../../index.php?page=connexion');
            exit;
        }

        $id_tournoi = isset($_POST['id_tournoi']) ? (int) $_POST['id_tournoi'] : 0;
        $tournoi = $this->tournoiModel->selecttournoi($id_tournoi);

        if (!$tournoi) {
            $_SESSION['erreur_tournoi'] = 'Tournoi introuvable.';
            header('location: ../../index.php?page=tournois');
            exit;
        }

        if (!$this->tournoiModel->peutModifier($tournoi, $_SESSION['user_role'], $_SESSION['user_id'])) {
            $_SESSION['erreur_tournoi'] = 'Ce tournoi est terminé ou vous n\'avez pas les droits pour le modifier.';
            header('location: ../../index.php?page=tournois');
            exit;
        }

        $inscriptions = $this->inscriptionModel->selectByTournoi($id_tournoi);
        if (empty($inscriptions)) {
            $_SESSION['erreur_resultats'] = 'Aucun joueur inscrit à ce tournoi.';
            header('location: ../../index.php?page=gerer_tournoi&id_tournoi=' . $id_tournoi);
            exit;
        }

        $credits_1 = isset($_POST['credits_1']) ? (int) $_POST['credits_1'] : 0;
        $credits_2 = isset($_POST['credits_2']) ? (int) $_POST['credits_2'] : 0;
        $credits_3 = isset($_POST['credits_3']) ? (int) $_POST['credits_3'] : 0;

        if ($credits_1 < 0 || $credits_2 < 0 || $credits_3 < 0) {
            $_SESSION['erreur_resultats'] = 'Les crédits du barème ne peuvent pas être négatifs.';
            header('location: ../../index.php?page=gerer_tournoi&id_tournoi=' . $id_tournoi);
            exit;
        }

        $cagnotte = $this->tournoiModel->calculerCagnotteMax($tournoi, count($inscriptions));
        $totalTop3 = $credits_1 + $credits_2 + $credits_3;

        if ($totalTop3 > $cagnotte['max']) {
            $_SESSION['erreur_resultats'] = 'Le total du top 3 (' . $totalTop3 . ') dépasse le maximum autorisé (' . $cagnotte['max'] . ' crédits).';
            header('location: ../../index.php?page=gerer_tournoi&id_tournoi=' . $id_tournoi);
            exit;
        }

        $classements = isset($_POST['classement']) ? $_POST['classement'] : [];
        $date_attribution = date('Y-m-d H:i:s');
        $nbJoueurs = count($inscriptions);
        $rangsUtilises = [];

        foreach ($inscriptions as $insc) {
            $id_insc = (int) $insc['id'];
            $rang = isset($classements[$id_insc]) ? (int) $classements[$id_insc] : 0;

            if ($rang < 1 || $rang > $nbJoueurs) {
                $_SESSION['erreur_resultats'] = 'Les classements doivent être compris entre 1 et ' . $nbJoueurs . '.';
                header('location: ../../index.php?page=gerer_tournoi&id_tournoi=' . $id_tournoi);
                exit;
            }

            if (in_array($rang, $rangsUtilises)) {
                $_SESSION['erreur_resultats'] = 'Deux joueurs ne peuvent pas avoir le même classement.';
                header('location: ../../index.php?page=gerer_tournoi&id_tournoi=' . $id_tournoi);
                exit;
            }

            $rangsUtilises[] = $rang;
        }

        $creditParticipation = ($cagnotte['base'] > 0) ? 25 : 0;

        foreach ($inscriptions as $insc) {
            $id_insc = (int) $insc['id'];
            $rang = (int) $classements[$id_insc];

            if ($rang === 1) {
                $gain = $credits_1;
            } elseif ($rang === 2) {
                $gain = $credits_2;
            } elseif ($rang === 3) {
                $gain = $credits_3;
            } else {
                $gain = $creditParticipation;
            }

            $existant = $this->resultatModel->selectByInscription($id_insc);
            if ($existant) {
                $this->resultatModel->updateresultat($existant['id'], $rang, $id_insc, $existant['score'], $existant['gain_credit'], $existant['statut_attribution'], $existant['date_attribution']);
            } else {
                $this->resultatModel->ajouterresultat($rang, $id_insc, null, $gain, 'attribue', $date_attribution);
                $id_resultat = (int) $this->bdd->lastInsertId();

                if ($gain > 0) {
                    $portefeuille = $this->portefeuilleModel->obtenirOuCreerPourJoueur($insc['id_joueur']);
                    $this->portefeuilleModel->ajouterCredits($portefeuille['id'], $gain);
                    $description = 'Gain tournoi ' . $tournoi['nom'] . ' (Rang #' . $rang . ')';
                    $this->mouvementModel->ajoutermouvement('gain', $gain, $description, 'tournoi', $date_attribution, $portefeuille['id'], null, $id_resultat, $id_insc);
                }
            }
        }

        $this->tournoiModel->changerStatut($id_tournoi, 'termine');

        $_SESSION['succes_classement'] = 'Résultats enregistrés et crédits distribués.';
        header('location: ../../index.php?page=classement&id_tournoi=' . $id_tournoi);
        exit;
    }

    public function desinscrire()
    {
        if (!isset($_SESSION['user_id'])) {
            header('location: ../../index.php?page=connexion');
            exit;
        }

        $retour = isset($_POST['retour']) && $_POST['retour'] === 'profil' ? 'profil' : 'tournois';
        $cleErreur = ($retour === 'profil') ? 'erreur_profil' : 'erreur_tournoi';

        if ($_SESSION['user_role'] !== 'joueur') {
            header('location: ../../index.php?page=' . $retour);
            exit;
        }

        $id_tournoi = isset($_POST['id_tournoi']) ? (int) $_POST['id_tournoi'] : 0;
        $tournoi = $this->tournoiModel->selecttournoi($id_tournoi);

        if (!$tournoi) {
            $_SESSION[$cleErreur] = 'Tournoi introuvable.';
            header('location: ../../index.php?page=' . $retour);
            exit;
        }

        $inscription = $this->inscriptionModel->selectByJoueurEtTournoi($_SESSION['user_id'], $id_tournoi);
        if (!$inscription) {
            $_SESSION[$cleErreur] = 'Vous n\'êtes pas inscrit à ce tournoi.';
            header('location: ../../index.php?page=' . $retour);
            exit;
        }

        if ($tournoi['statut'] === 'termine') {
            $_SESSION[$cleErreur] = 'Impossible d\'annuler : ce tournoi est terminé.';
            header('location: ../../index.php?page=' . $retour);
            exit;
        }

        $tempsRestant = strtotime($tournoi['date_debut']) - time();
        if ($tempsRestant < 24 * 3600) {
            $_SESSION[$cleErreur] = 'Impossible d\'annuler à moins de 24h du début du tournoi.';
            header('location: ../../index.php?page=' . $retour);
            exit;
        }

        $id_inscription = (int) $inscription['id'];
        $this->mouvementModel->detacherInscription($id_inscription);
        $this->inscriptionModel->supprimerinscription($id_inscription);

        $prix = (float) $tournoi['prix_acces'];
        if ($prix > 0) {
            $portefeuille = $this->portefeuilleModel->obtenirOuCreerPourJoueur($_SESSION['user_id']);
            $this->portefeuilleModel->ajouterCredits($portefeuille['id'], $prix);
            $date_now = date('Y-m-d H:i:s');
            $description = 'Remboursement annulation ' . $tournoi['nom'];
            $this->mouvementModel->ajoutermouvement('remboursement', (int) $prix, $description, 'annulation_inscription', $date_now, $portefeuille['id']);
        }

        if ($retour === 'profil') {
            $_SESSION['succes_profil'] = 'Inscription annulée et crédits remboursés.';
        } else {
            $_SESSION['succes_tournoi'] = 'Inscription annulée et crédits remboursés.';
        }

        header('location: ../../index.php?page=' . $retour);
        exit;
    }

    public function supprimer()
    {
        if (!isset($_SESSION['user_id'])) {
            header('location: ../../index.php?page=connexion');
            exit;
        }

        $retour = isset($_POST['retour']) && $_POST['retour'] === 'profil' ? 'profil' : 'tournois';
        $id_tournoi = isset($_POST['id_tournoi']) ? (int) $_POST['id_tournoi'] : 0;
        $tournoi = $this->tournoiModel->selecttournoi($id_tournoi);

        if (!$tournoi) {
            header('location: ../../index.php?page=' . $retour);
            exit;
        }

        if (!$this->tournoiModel->peutModifier($tournoi, $_SESSION['user_role'], $_SESSION['user_id'])) {
            $cleErreur = ($retour === 'profil') ? 'erreur_profil' : 'erreur_tournoi';
            $_SESSION[$cleErreur] = 'Ce tournoi est terminé : seul l\'administrateur peut le supprimer.';
            header('location: ../../index.php?page=' . $retour);
            exit;
        }

        $doitRembourser = true;
        if ($tournoi['statut'] === 'termine') {
            $doitRembourser = (isset($_POST['rembourser']) && $_POST['rembourser'] === '1');
        }

        $inscriptions = $this->inscriptionModel->selectByTournoi($id_tournoi);
        $prix = (float) $tournoi['prix_acces'];
        $date_now = date('Y-m-d H:i:s');

        foreach ($inscriptions as $insc) {
            $id_insc = (int) $insc['id'];

            if ($doitRembourser && $prix > 0) {
                $portefeuille = $this->portefeuilleModel->obtenirOuCreerPourJoueur($insc['id_joueur']);
                $this->portefeuilleModel->ajouterCredits($portefeuille['id'], $prix);
                $description = 'Remboursement suppression tournoi ' . $tournoi['nom'];
                $this->mouvementModel->ajoutermouvement('remboursement', (int) $prix, $description, 'suppression_tournoi', $date_now, $portefeuille['id']);
            }

            $res = $this->resultatModel->selectByInscription($id_insc);
            if ($res) {
                $this->mouvementModel->detacherResultat($res['id']);
                $this->resultatModel->supprimerresultat($res['id']);
            }

            $this->mouvementModel->detacherInscription($id_insc);
        }

        $this->inscriptionModel->supprimerParTournoi($id_tournoi);
        $this->tournoiModel->supprimertournoi($id_tournoi);

        if ($doitRembourser) {
            $portefeuilleCreateur = null;
            if ($tournoi['type_organisateur'] === 'joueur' && !empty($tournoi['id_joueur_organisateur'])) {
                $portefeuilleCreateur = $this->portefeuilleModel->obtenirOuCreerPourJoueur($tournoi['id_joueur_organisateur']);
            } elseif ($tournoi['type_organisateur'] === 'enseigne' && !empty($tournoi['id_enseigne_organisatrice'])) {
                $portefeuilleCreateur = $this->portefeuilleModel->selectByEnseigne($tournoi['id_enseigne_organisatrice']);
            }

            if ($portefeuilleCreateur) {
                $this->portefeuilleModel->ajouterCredits($portefeuilleCreateur['id'], 25);
                $descRemboursement = 'Remboursement création tournoi ' . $tournoi['nom'];
                $this->mouvementModel->ajoutermouvement('remboursement', 25, $descRemboursement, 'suppression_tournoi', $date_now, $portefeuilleCreateur['id']);

                if ($tournoi['type_organisateur'] === 'enseigne' && (float) $tournoi['cash_prize'] > 0) {
                    $cashRembourse = (float) $tournoi['cash_prize'];
                    $this->portefeuilleModel->ajouterCredits($portefeuilleCreateur['id'], $cashRembourse);
                    $descCash = 'Remboursement cashprize tournoi ' . $tournoi['nom'];
                    $this->mouvementModel->ajoutermouvement('remboursement', (int) $cashRembourse, $descCash, 'suppression_tournoi', $date_now, $portefeuilleCreateur['id']);
                }
            }
        }

        $messageSucces = $doitRembourser ? 'Tournoi supprimé et crédits remboursés.' : 'Tournoi supprimé sans remboursement.';
        if ($retour === 'profil') {
            $_SESSION['succes_profil'] = $messageSucces;
        } else {
            $_SESSION['succes_tournoi'] = $messageSucces;
        }

        header('location: ../../index.php?page=' . $retour);
        exit;
    }
}

if (isset($_POST['action'])) {
    $ctrl = new TournoiController($bdd);

    if ($_POST['action'] === 'creer') {
        $ctrl->creer();
    } elseif ($_POST['action'] === 'inscrire') {
        $ctrl->inscrire();
    } elseif ($_POST['action'] === 'desinscrire') {
        $ctrl->desinscrire();
    } elseif ($_POST['action'] === 'supprimer') {
        $ctrl->supprimer();
    } elseif ($_POST['action'] === 'enregistrer_resultats') {
        $ctrl->enregistrerResultats();
    }
}
?>
