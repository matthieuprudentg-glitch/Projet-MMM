<?php
session_start();

header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['user_id'])) {
    http_response_code(403);
    echo json_encode([]);
    exit;
}

include('../../bdd/api.php');
include('../../bdd/bdd.php');
include('../../model/jeu/jeumodel.php');

$q = isset($_GET['q']) ? trim($_GET['q']) : '';

if (strlen($q) < 2) {
    echo json_encode([]);
    exit;
}

$modelJeu = new jeu($bdd);
$jeuxBdd = $modelJeu->rechercherParNom($q);

$resultats = [];
$nomsPresents = [];
$correspondanceExacte = false;

foreach ($jeuxBdd as $j) {
    $nomMinuscule = mb_strtolower($j['nom'], 'UTF-8');
    $nomsPresents[] = $nomMinuscule;

    if ($nomMinuscule === mb_strtolower($q, 'UTF-8')) {
        $correspondanceExacte = true;
    }

    $resultats[] = [
        'nom' => $j['nom'],
        'categorie' => $j['categorie'] ? $j['categorie'] : '',
        'plateforme' => $j['plateforme'] ? $j['plateforme'] : '',
        'version' => $j['version'] ? $j['version'] : '',
        'img_poster' => $j['img_poster'] ? $j['img_poster'] : '',
        'img_banniere' => $j['img_banniere'] ? $j['img_banniere'] : '',
    ];
}

if ($correspondanceExacte) {
    echo json_encode($resultats);
    exit;
}

$url = 'https://api.rawg.io/api/games?key=' . urlencode($rawg_api_key) . '&search=' . urlencode($q) . '&page_size=6';

$reponse = false;

if (function_exists('curl_init')) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    $reponse = curl_exec($ch);
    curl_close($ch);
} else {
    $reponse = @file_get_contents($url);
}

if ($reponse) {
    $data = json_decode($reponse, true);

    if (isset($data['results']) && is_array($data['results'])) {
        foreach ($data['results'] as $item) {
            if (count($resultats) >= 6) {
                break;
            }

            $nomMinuscule = mb_strtolower($item['name'], 'UTF-8');
            if (in_array($nomMinuscule, $nomsPresents)) {
                continue;
            }

            $categorie = '';
            if (!empty($item['genres'][0]['name'])) {
                $categorie = $item['genres'][0]['name'];
            }

            $listePlateformes = [];
            if (!empty($item['platforms']) && is_array($item['platforms'])) {
                foreach ($item['platforms'] as $p) {
                    if (!empty($p['platform']['name'])) {
                        $listePlateformes[] = $p['platform']['name'];
                    }
                }
            }
            $plateforme = implode(', ', array_slice($listePlateformes, 0, 4));

            $image = '';
            if (!empty($item['background_image'])) {
                $image = $item['background_image'];
            }

            $version = '';
            if (!empty($item['released'])) {
                $version = $item['released'];
            }

            $nomsPresents[] = $nomMinuscule;
            $resultats[] = [
                'nom' => $item['name'],
                'categorie' => $categorie,
                'plateforme' => $plateforme,
                'version' => $version,
                'img_poster' => $image,
                'img_banniere' => $image,
            ];
        }
    }
}

echo json_encode($resultats);
?>
