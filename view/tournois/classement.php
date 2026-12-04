<?php
include('model/tournoi/tournoimodel.php');
include('model/resultat/resultatmodel.php');
include('bdd/bdd.php');

$modelTournoi = new tournoi($bdd);
$modelResultat = new resultat($bdd);

$id_tournoi = isset($_GET['id_tournoi']) ? (int) $_GET['id_tournoi'] : 0;
$tournoi = $modelTournoi->selectDetailTournoi($id_tournoi);
$classement = $tournoi ? $modelResultat->selectClassementTournoi($id_tournoi) : [];

$peutGerer = false;
if ($tournoi && isset($_SESSION['user_id'])) {
    $peutGerer = $modelTournoi->peutModifier($tournoi, $_SESSION['user_role'], $_SESSION['user_id']);
}
?>
<div class="max-w-container mx-auto px-8 py-12">

    <?php if (!$tournoi) { ?>
    <div class="border-2 border-danger bg-pale p-8 space-y-4">
        <div class="font-condensed font-bold text-3xl uppercase text-danger">TOURNOI INTROUVABLE</div>
        <a href="index.php?page=tournois" class="inline-block font-condensed font-bold text-sm uppercase bg-primary text-white px-6 py-3 shadow-hard-ink">
            RETOUR AUX TOURNOIS
        </a>
    </div>
    <?php } else { ?>

    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10">
        <div>
            <div class="font-mono text-xs text-primary uppercase tracking-widest mb-2">
                <?= htmlspecialchars($tournoi['jeu_nom']) ?> / TOURNOI #<?= (int) $tournoi['id'] ?>
            </div>
            <h1 class="font-condensed font-bold uppercase text-ink leading-none mb-2 text-6xl">
                CLASSEMENT : <?= htmlspecialchars($tournoi['nom']) ?>
            </h1>
            <p class="text-muted text-sm">
                Date : <?= date('d-m-Y H:i', strtotime($tournoi['date_debut'])) ?> / Statut : <?= htmlspecialchars(strtoupper($tournoi['statut'] ?: 'OUVERT')) ?>
            </p>
        </div>
        <div class="flex gap-3 flex-shrink-0">
            <?php if ($peutGerer) { ?>
            <a href="index.php?page=gerer_tournoi&id_tournoi=<?= (int) $tournoi['id'] ?>" class="font-condensed font-bold text-sm uppercase tracking-wide bg-accent text-ink px-6 py-3 shadow-hard-yellow hover:bg-accent-light">
                GÉRER LES RÉSULTATS →
            </a>
            <?php } ?>
            <a href="index.php?page=tournois" class="font-condensed font-bold text-sm uppercase tracking-wide border-2 border-ink text-ink px-6 py-3 shadow-hard-ink hover:bg-ink hover:text-white">
                RETOUR AUX TOURNOIS
            </a>
        </div>
    </div>

    <?php if (!empty($_SESSION['succes_classement'])) { ?>
    <div class="mb-8 border-2 border-success bg-pale p-4">
        <span class="font-mono text-xs uppercase tracking-widest text-ink font-bold"><?= htmlspecialchars($_SESSION['succes_classement']) ?></span>
    </div>
    <?php unset($_SESSION['succes_classement']); ?>
    <?php } ?>

    <?php $num = '01'; $titre = 'CLASSEMENT FINAL DU TOURNOI'; $ref = ''; include('view/commun/titre_section.php'); ?>

    <?php if (empty($classement)) { ?>
    <div class="border border-primary bg-pale p-8 font-mono text-xs text-muted uppercase tracking-widest">
        Les résultats de ce tournoi n'ont pas encore été saisis.
    </div>
    <?php } else { ?>
    <div class="border-2 border-primary shadow-hard-blue bg-offwhite overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b border-primary bg-pale">
                    <th class="text-left px-5 py-3 font-mono text-xs text-primary uppercase tracking-widest">RANG</th>
                    <th class="text-left px-5 py-3 font-mono text-xs text-primary uppercase tracking-widest">JOUEUR</th>
                    <th class="text-left px-5 py-3 font-mono text-xs text-primary uppercase tracking-widest">CRÉDITS GAGNÉS</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($classement as $ligne) { ?>
                <?php
                $rang = (int) $ligne['classement'];
                $classeLigne = '';
                if ($rang === 1) {
                    $classeLigne = 'bg-accent';
                } elseif ($rang <= 3) {
                    $classeLigne = 'bg-pale';
                }
                ?>
                <tr class="border-b border-primary last:border-b-0 <?= $classeLigne ?>">
                    <td class="px-5 py-4 font-condensed font-bold text-3xl text-ink">#<?= $rang ?></td>
                    <td class="px-5 py-4 font-condensed font-bold text-2xl uppercase text-ink"><?= htmlspecialchars($ligne['pseudo']) ?></td>
                    <td class="px-5 py-4 font-condensed font-bold text-2xl text-success">+<?= (int) $ligne['gain_credit'] ?> CRÉDITS</td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
    <?php } ?>

    <?php } ?>

</div>
