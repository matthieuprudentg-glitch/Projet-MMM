<?php
session_start();

include('../../model/joueur/joueurmodel.php');
include('../../model/enseigne/enseignemodel.php');
include('../../model/portefeuille/portefeuillemodel.php');
include('../../bdd/bdd.php');

class AuthController
{
    private $bdd;
    private $joueurModel;
    private $enseigneModel;
    private $portefeuilleModel;

    public function __construct($bdd)
    {
        $this->bdd = $bdd;
        $this->joueurModel = new joueur($bdd);
        $this->enseigneModel = new enseigne($bdd);
        $this->portefeuilleModel = new portefeuille($bdd);
    }

    public function connecter()
    {
        $email = isset($_POST['email']) ? trim($_POST['email']) : '';
        $mdp = isset($_POST['mdp']) ? $_POST['mdp'] : '';

        if (empty($email)) {
            $_SESSION['erreur_connexion'] = 'Veuillez indiquer votre adresse email.';
            header('location: ../../index.php?page=connexion');
            exit;
        }

        if (empty($mdp)) {
            $_SESSION['erreur_connexion'] = 'Veuillez indiquer votre mot de passe.';
            header('location: ../../index.php?page=connexion');
            exit;
        }

        if ($email === 'admin@admin.com' && $mdp === 'admin') {
            $_SESSION['user_id'] = 0;
            $_SESSION['user_nom'] = 'ADMIN';
            $_SESSION['user_role'] = 'admin';
            header('location: ../../index.php?page=accueil');
            exit;
        }

        $joueur = $this->joueurModel->connecter($email, $mdp);
        if ($joueur) {
            $_SESSION['user_id'] = $joueur['id'];
            $_SESSION['user_nom'] = $joueur['pseudo'];
            $_SESSION['user_role'] = 'joueur';
            header('location: ../../index.php?page=accueil');
            exit;
        }

        $enseigne = $this->enseigneModel->connecter($email, $mdp);
        if ($enseigne) {
            if ($enseigne['statut_compte'] === 'refuse') {
                $_SESSION['erreur_connexion'] = 'Votre compte partenaire a été refusé.';
                header('location: ../../index.php?page=connexion');
                exit;
            }
            $_SESSION['user_id'] = $enseigne['id'];
            $_SESSION['user_nom'] = $enseigne['nom'];
            $_SESSION['user_role'] = 'partenaire';
            header('location: ../../index.php?page=accueil');
            exit;
        }

        $_SESSION['erreur_connexion'] = 'Email ou mot de passe incorrect.';
        header('location: ../../index.php?page=connexion');
        exit;
    }

    public function inscrire()
    {
        $type_compte = isset($_POST['type_compte']) ? $_POST['type_compte'] : 'joueur';
        $email = isset($_POST['email']) ? trim($_POST['email']) : '';
        $mdp = isset($_POST['mdp']) ? $_POST['mdp'] : '';
        $mdp_confirm = isset($_POST['mdp_confirm']) ? $_POST['mdp_confirm'] : '';
        $cgu = isset($_POST['cgu']) ? 1 : 0;

        if (empty($email)) {
            $_SESSION['erreur_connexion'] = 'Veuillez indiquer votre adresse email.';
            header('location: ../../index.php?page=connexion');
            exit;
        }

        if (empty($mdp)) {
            $_SESSION['erreur_connexion'] = 'Veuillez indiquer un mot de passe.';
            header('location: ../../index.php?page=connexion');
            exit;
        }

        if ($mdp !== $mdp_confirm) {
            $_SESSION['erreur_connexion'] = 'Les mots de passe ne correspondent pas.';
            header('location: ../../index.php?page=connexion');
            exit;
        }

        if ($cgu !== 1) {
            $_SESSION['erreur_connexion'] = 'Vous devez accepter les conditions d\'utilisation.';
            header('location: ../../index.php?page=connexion');
            exit;
        }

        if ($email === 'admin@admin.com') {
            $_SESSION['erreur_connexion'] = 'Cette adresse email est déjà utilisée.';
            header('location: ../../index.php?page=connexion');
            exit;
        }

        if ($this->joueurModel->emailExiste($email)) {
            $_SESSION['erreur_connexion'] = 'Cette adresse email est déjà utilisée.';
            header('location: ../../index.php?page=connexion');
            exit;
        }

        if ($this->enseigneModel->emailExiste($email)) {
            $_SESSION['erreur_connexion'] = 'Cette adresse email est déjà utilisée.';
            header('location: ../../index.php?page=connexion');
            exit;
        }

        if ($type_compte === 'partenaire') {
            $nom_enseigne = isset($_POST['nom_enseigne']) ? trim($_POST['nom_enseigne']) : '';
            $description = isset($_POST['description']) ? trim($_POST['description']) : '';
            $categorie = isset($_POST['categorie']) ? $_POST['categorie'] : 'sponsor';
            $categories_autorisees = ['editeur', 'plateforme', 'media', 'evenement', 'sponsor'];

            if (!in_array($categorie, $categories_autorisees)) {
                $categorie = 'sponsor';
            }

            if (empty($nom_enseigne)) {
                $_SESSION['erreur_connexion'] = 'Veuillez indiquer le nom de votre enseigne.';
                header('location: ../../index.php?page=connexion');
                exit;
            }

            if ($description === '') {
                $description = null;
            }

            $logo = null;
            if (isset($_FILES['logo']) && $_FILES['logo']['error'] === 0) {
                $extension = strtolower(pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION));
                $extensions_autorisees = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

                if (!in_array($extension, $extensions_autorisees)) {
                    $_SESSION['erreur_connexion'] = 'Format de logo non autorisé (jpg, jpeg, png, webp, gif).';
                    header('location: ../../index.php?page=connexion');
                    exit;
                }

                $dossier = '../../assets/img/partenaires/';
                if (!is_dir($dossier)) {
                    mkdir($dossier, 0777, true);
                }

                $nom_fichier = time() . '_' . basename($_FILES['logo']['name']);
                $chemin_complet = $dossier . $nom_fichier;

                if (move_uploaded_file($_FILES['logo']['tmp_name'], $chemin_complet)) {
                    $logo = 'assets/img/partenaires/' . $nom_fichier;
                }
            }

            $resultat = $this->enseigneModel->ajouterenseigne($nom_enseigne, $email, $mdp, $logo, 'en attente', $description, $cgu, $categorie);
        } else {
            $nom = isset($_POST['nom']) ? trim($_POST['nom']) : '';
            $prenom = isset($_POST['prenom']) ? trim($_POST['prenom']) : '';
            $pseudo = isset($_POST['pseudo']) ? trim($_POST['pseudo']) : '';
            $professionnel = isset($_POST['professionnel']) ? $_POST['professionnel'] : 'amateur';

            if (empty($nom)) {
                $_SESSION['erreur_connexion'] = 'Veuillez indiquer votre nom.';
                header('location: ../../index.php?page=connexion');
                exit;
            }

            if (empty($prenom)) {
                $_SESSION['erreur_connexion'] = 'Veuillez indiquer votre prénom.';
                header('location: ../../index.php?page=connexion');
                exit;
            }

            if (empty($pseudo)) {
                $_SESSION['erreur_connexion'] = 'Veuillez indiquer votre pseudo.';
                header('location: ../../index.php?page=connexion');
                exit;
            }

            if ($professionnel !== 'amateur' && $professionnel !== 'professionnel') {
                $professionnel = 'amateur';
            }

            if ($this->joueurModel->pseudoExiste($pseudo)) {
                $_SESSION['erreur_connexion'] = 'Ce pseudo est déjà utilisé.';
                header('location: ../../index.php?page=connexion');
                exit;
            }

            $date_creation = date('Y-m-d H:i:s');
            $resultat = $this->joueurModel->ajouterjoueur($nom, $prenom, $pseudo, $email, $mdp, $professionnel, $date_creation, 0, null, $cgu);

            if ($resultat) {
                $id_joueur = $this->bdd->lastInsertId();
                $this->portefeuilleModel->obtenirOuCreerPourJoueur($id_joueur);
            }
        }

        if ($resultat) {
            $_SESSION['succes_connexion'] = 'Compte créé avec succès. Vous pouvez maintenant vous connecter.';
            header('location: ../../index.php?page=connexion');
            exit;
        }

        $_SESSION['erreur_connexion'] = 'Une erreur est survenue. Veuillez réessayer.';
        header('location: ../../index.php?page=connexion');
        exit;
    }

    public function deconnecter()
    {
        session_destroy();
        header('location: ../../index.php?page=accueil');
        exit;
    }
}

if (isset($_POST['action'])) {
    $ctrl = new AuthController($bdd);

    if ($_POST['action'] === 'connecter') {
        $ctrl->connecter();
    } elseif ($_POST['action'] === 'inscrire') {
        $ctrl->inscrire();
    } elseif ($_POST['action'] === 'deconnecter') {
        $ctrl->deconnecter();
    }
}
?>
