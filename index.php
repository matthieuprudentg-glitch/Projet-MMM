<?php 

session_start();

$page = isset($_GET['page']) ? $_GET['page'] : 'accueil';

if ($page === 'profil' && !isset($_SESSION['user_id'])) {
    header('location: index.php?page=connexion');
    exit;
}

if ($page === 'credits' && !isset($_SESSION['user_id'])) {
    header('location: index.php?page=connexion');
    exit;
}

if ($page === 'credits' && $_SESSION['user_role'] !== 'joueur') {
    header('location: index.php?page=accueil');
    exit;
}

if ($page === 'creer_tournoi' && !isset($_SESSION['user_id'])) {
    header('location: index.php?page=connexion');
    exit;
}

if ($page === 'gerer_tournoi' && !isset($_SESSION['user_id'])) {
    header('location: index.php?page=connexion');
    exit;
}

include('view/commun/header.php');

switch ($page) {

    case 'accueil':
        include('view/accueil/accueil.php');
        break;

    case 'connexion':
        include('view/auth/connexion.php');
        break;

    case 'tournois':
        include('view/tournois/tournois.php');
        break;

    case 'creer_tournoi':
        include('view/tournois/creer_tournoi.php');
        break;

    case 'gerer_tournoi':
        include('view/tournois/gerer_tournoi.php');
        break;

    case 'classement':
        include('view/tournois/classement.php');
        break;

    case 'profil':
        include('view/profil/profil.php');
        break;

    case 'credits':
        include('view/credits/credits.php');
        break;

    case 'partenaires':
        include('view/partenaires/partenaires.php');
        break;

    default:
        include('view/accueil/accueil.php');
        break;
}

include('view/commun/footer.php');
?>
