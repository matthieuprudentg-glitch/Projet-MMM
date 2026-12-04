<?php
include('model/tournoi/tournoimodel.php');
include('model/inscription/inscriptionmodel.php');
include('bdd/bdd.php');

$modelTournoi = new tournoi($bdd);
$modelInscription = new inscription($bdd);

$estConnecte = isset($_SESSION['user_id']);
$roleConnecte = $estConnecte ? $_SESSION['user_role'] : '';
$estPartenaire = ($roleConnecte === 'partenaire');

$filtreJeu = isset($_GET['jeu']) ? trim($_GET['jeu']) : '';
$filtreDate = isset($_GET['date']) ? trim($_GET['date']) : '';
$filtreStatut = isset($_GET['statut']) ? trim($_GET['statut']) : '';
$filtrePrixMax = isset($_GET['prix_max']) ? trim($_GET['prix_max']) : '';

$tournois = $modelTournoi->selectCatalogue($filtreJeu, $filtreDate, $filtreStatut, $filtrePrixMax);
$couleursProjet = ['bg-primary', 'bg-accent', 'bg-ink', 'bg-success', 'bg-danger', 'bg-warn'];
?>
<div class="max-w-container mx-auto px-8 py-12">

    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10">
        <div>
            <h1 class="font-condensed font-bold uppercase text-ink leading-none mb-3 text-6xl">
                CATALOGUE DES TOURNOIS
            </h1>
            <p class="text-muted text-base">
                Consulte les tournois ouverts et rejoins une compétition.
            </p>
        </div>
        <?php if ($estConnecte) { ?>
        <a href="index.php?page=creer_tournoi" class="font-condensed font-bold text-sm uppercase tracking-wide bg-accent text-ink px-6 py-3 shadow-hard-yellow hover:bg-accent-light inline-block flex-shrink-0">
            CRÉER UN TOURNOI →
        </a>
        <?php } ?>
    </div>

    <?php if (!empty($_SESSION['succes_tournoi'])) { ?>
    <div class="mb-8 border-2 border-success bg-pale p-4">
        <span class="font-mono text-xs uppercase tracking-widest text-ink font-bold"><?= htmlspecialchars($_SESSION['succes_tournoi']) ?></span>
    </div>
    <?php unset($_SESSION['succes_tournoi']); ?>
    <?php } ?>

    <?php if (!empty($_SESSION['erreur_tournoi'])) { ?>
    <div class="mb-8 border-2 border-danger bg-pale p-4">
        <span class="font-mono text-xs uppercase tracking-widest text-danger font-bold"><?= htmlspecialchars($_SESSION['erreur_tournoi']) ?></span>
    </div>
    <?php unset($_SESSION['erreur_tournoi']); ?>
    <?php } ?>

    <?php $num = '01'; $titre = 'LISTE DES TOURNOIS'; $ref = ''; include('view/commun/titre_section.php'); ?>

    <form method="GET" action="index.php" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-5 gap-4 mb-8 pb-6 border-b border-primary">
        <input type="hidden" name="page" value="tournois">
        <div>
            <label class="font-mono text-xs text-primary uppercase tracking-widest block mb-1">JEU OU TOURNOI</label>
            <input type="text" name="jeu" value="<?= htmlspecialchars($filtreJeu) ?>" placeholder="Tous les jeux"
                class="w-full border border-ink px-3 py-2 font-sans text-sm bg-offwhite focus:border-primary focus:outline-none">
        </div>
        <div>
            <label class="font-mono text-xs text-primary uppercase tracking-widest block mb-1">DATE</label>
            <input type="date" name="date" min="2020-01-01" max="2100-12-31" value="<?= htmlspecialchars($filtreDate) ?>"
                class="w-full border border-ink px-3 py-2 font-sans text-sm bg-offwhite focus:border-primary focus:outline-none">
        </div>
        <div>
            <label class="font-mono text-xs text-primary uppercase tracking-widest block mb-1">STATUT</label>
            <select name="statut" class="w-full border border-ink px-3 py-2 font-sans text-sm bg-offwhite focus:border-primary focus:outline-none">
                <option value="">Tous</option>
                <option value="ouvert" <?= $filtreStatut === 'ouvert' ? 'selected' : '' ?>>Ouvert</option>
                <option value="termine" <?= $filtreStatut === 'termine' ? 'selected' : '' ?>>Terminé</option>
            </select>
        </div>
        <div>
            <label class="font-mono text-xs text-primary uppercase tracking-widest block mb-1">PRIX MAX (CRÉDITS)</label>
            <input type="number" name="prix_max" min="0" value="<?= htmlspecialchars($filtrePrixMax) ?>" placeholder="Ex : 200"
                class="w-full border border-ink px-3 py-2 font-sans text-sm bg-offwhite focus:border-primary focus:outline-none">
        </div>
        <div class="flex items-end">
            <button type="submit" class="w-full font-condensed font-bold text-sm uppercase tracking-wide bg-primary text-white py-2.5 shadow-hard-ink hover:bg-primary-light">
                FILTRER
            </button>
        </div>
    </form>

    <?php if (empty($tournois)) { ?>
    <div class="border border-primary bg-pale p-8 font-mono text-xs text-muted uppercase tracking-widest">
        Aucun tournoi trouvé pour le moment.
    </div>
    <?php } else { ?>
    <?php foreach ($tournois as $t) { ?>
    <?php
    $nbInscrits = (int) $t['nb_inscrits'];
    $nbPlace = (int) $t['nb_place'];
    $placesRestantes = $nbPlace - $nbInscrits;
    $estComplet = ($placesRestantes <= 0);
    $estTermine = ($t['statut'] === 'termine');
    $estCommence = (strtotime($t['date_debut']) <= time());
    $couleurCase = $couleursProjet[array_rand($couleursProjet)];
    $dejaInscrit = ($roleConnecte === 'joueur') ? $modelInscription->estInscrit($_SESSION['user_id'], $t['id']) : false;
    if ($estTermine) {
        $texteStatut = 'TERMINÉ';
    } elseif ($estComplet) {
        $texteStatut = 'COMPLET';
    } else {
        $texteStatut = mb_strtoupper($t['statut'] ?: 'OUVERT', 'UTF-8');
    }
    ?>
    <div class="border-2 border-primary mb-8 shadow-hard-ink bg-offwhite">
        <div class="relative h-56 sm:h-64 overflow-hidden border-b-2 border-primary <?= empty($t['jeu_banniere']) ? $couleurCase : 'bg-ink' ?>">
            <?php if (!empty($t['jeu_banniere'])) { ?>
            <img src="<?= htmlspecialchars($t['jeu_banniere']) ?>" alt="<?= htmlspecialchars($t['jeu_nom']) ?>" class="w-full h-full object-cover object-top opacity-85">
            <div class="absolute inset-0 bg-ink bg-opacity-25 pointer-events-none"></div>
            <?php } ?>
            <div class="absolute top-4 left-4 right-4 flex items-center justify-between flex-wrap gap-2 z-10">
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="font-mono text-xs uppercase tracking-widest px-2 py-0.5 <?= $estTermine ? 'bg-ink text-white border border-ink' : 'bg-primary text-white border border-primary' ?>">
                        <?= htmlspecialchars($texteStatut) ?>
                    </span>
                    <?php if (!empty($t['jeu_categorie'])) { ?>
                    <span class="font-mono text-xs uppercase tracking-widest px-2 py-0.5 bg-offwhite text-ink border border-primary">
                        <?= htmlspecialchars($t['jeu_categorie']) ?>
                    </span>
                    <?php } ?>
                    <?php if ((float) $t['cash_prize'] > 0) { ?>
                    <span class="font-mono text-xs uppercase tracking-widest px-2 py-0.5 bg-accent text-ink border border-ink font-bold">
                        CASHPRIZE : <?= (int) $t['cash_prize'] ?> CRÉDITS
                    </span>
                    <?php } ?>
                </div>
            </div>
            <div class="absolute bottom-4 left-4 z-10">
                <div class="bg-offwhite border-2 border-primary px-4 py-2 shadow-hard-ink inline-block">
                    <h3 class="font-condensed font-bold uppercase text-ink leading-none text-4xl sm:text-5xl">
                        <?= htmlspecialchars($t['jeu_nom']) ?> <span class="text-primary text-2xl sm:text-3xl ml-2 font-semibold">/ <?= htmlspecialchars($t['nom']) ?></span>
                    </h3>
                </div>
            </div>
        </div>
        <div class="p-6 bg-offwhite flex items-end justify-between gap-6 flex-wrap">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 flex-1 min-w-[280px]">
                <div class="border-l-2 border-primary pl-4">
                    <div class="font-mono text-xs uppercase tracking-widest text-muted mb-1">DATE ET HEURE</div>
                    <div class="font-condensed text-2xl font-bold text-ink"><?= date('d-m-Y', strtotime($t['date_debut'])) ?></div>
                    <div class="font-mono text-xs text-muted"><?= date('H:i', strtotime($t['date_debut'])) ?></div>
                </div>
                <div class="border-l-2 border-primary pl-4">
                    <div class="font-mono text-xs uppercase tracking-widest text-muted mb-1">PLACES</div>
                    <div class="font-condensed text-2xl font-bold text-ink"><?= $nbInscrits ?> / <?= $nbPlace ?></div>
                    <div class="font-mono text-xs text-muted"><?= $placesRestantes > 0 ? $placesRestantes . ' restantes' : 'Complet' ?></div>
                </div>
                <div class="border-l-2 border-primary pl-4">
                    <div class="font-mono text-xs uppercase tracking-widest text-muted mb-1">FORMAT</div>
                    <div class="font-condensed text-xl font-bold text-ink uppercase leading-tight"><?= htmlspecialchars($t['type_tournoi'] ?: 'Standard') ?></div>
                </div>
                <div class="border-l-2 border-primary pl-4">
                    <div class="font-mono text-xs uppercase tracking-widest text-muted mb-1">DROIT D'ACCÈS</div>
                    <div class="font-condensed text-2xl font-bold text-primary">
                        <?= (float) $t['prix_acces'] > 0 ? (int) $t['prix_acces'] . ' CRÉDITS' : 'GRATUIT' ?>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-3 flex-wrap flex-shrink-0">
                <a href="index.php?page=classement&id_tournoi=<?= (int) $t['id'] ?>" class="font-condensed font-bold text-sm uppercase tracking-wide px-5 py-3 inline-block border-2 border-ink text-ink shadow-hard-ink hover:bg-ink hover:text-white">
                    CLASSEMENT
                </a>
                <?php if ($estConnecte && $modelTournoi->peutModifier($t, $roleConnecte, $_SESSION['user_id'])) { ?>
                <a href="index.php?page=gerer_tournoi&id_tournoi=<?= (int) $t['id'] ?>" class="font-condensed font-bold text-sm uppercase tracking-wide px-5 py-3 inline-block bg-accent text-ink shadow-hard-yellow hover:bg-accent-light">
                    GÉRER
                </a>
                <?php } ?>
                <?php if (!$estPartenaire) { ?>
                    <?php if (!$estConnecte) { ?>
                    <a href="index.php?page=connexion" class="font-condensed font-bold text-sm uppercase tracking-wide px-6 py-3 inline-block bg-primary text-white shadow-hard-ink hover:bg-primary-light">
                        SE CONNECTER POUR S'INSCRIRE →
                    </a>
                    <?php } elseif ($roleConnecte === 'joueur') { ?>
                        <?php if ($dejaInscrit) { ?>
                        <span class="font-condensed font-bold text-sm uppercase tracking-wide px-5 py-3 inline-block bg-success text-white">
                            DÉJÀ INSCRIT
                        </span>
                        <?php if (!$estTermine) { ?>
                        <?php $peutAnnuler = ((strtotime($t['date_debut']) - time()) >= 24 * 3600); ?>
                        <?php if ($peutAnnuler) { ?>
                        <form action="controller/tournois/tournoiController.php" method="POST" onsubmit="return confirm('Annuler votre inscription et récupérer vos crédits ?');">
                            <input type="hidden" name="action" value="desinscrire">
                            <input type="hidden" name="id_tournoi" value="<?= (int) $t['id'] ?>">
                            <input type="hidden" name="retour" value="tournois">
                            <button type="submit" class="font-condensed font-bold text-sm uppercase tracking-wide px-5 py-3 bg-danger text-white shadow-hard-ink">
                                ANNULER
                            </button>
                        </form>
                        <?php } else { ?>
                        <button type="button" disabled title="Annulation impossible à moins de 24h du début du tournoi" class="font-condensed font-bold text-sm uppercase tracking-wide px-5 py-3 bg-muted text-white opacity-60 cursor-not-allowed">
                            ANNULER
                        </button>
                        <?php } ?>
                        <?php } ?>
                        <?php } elseif ($estComplet || $estTermine || $estCommence) { ?>
                        <span class="font-condensed font-bold text-sm uppercase tracking-wide px-6 py-3 inline-block bg-ink text-white">
                            INSCRIPTIONS CLOSES
                        </span>
                        <?php } else { ?>
                        <form action="controller/tournois/tournoiController.php" method="POST">
                            <input type="hidden" name="action" value="inscrire">
                            <input type="hidden" name="id_tournoi" value="<?= (int) $t['id'] ?>">
                            <button type="submit" class="font-condensed font-bold text-sm uppercase tracking-wide px-6 py-3 bg-primary text-white shadow-hard-ink hover:bg-primary-light">
                                S'INSCRIRE AU TOURNOI →
                            </button>
                        </form>
                        <?php } ?>
                    <?php } ?>
                <?php } ?>
            </div>
        </div>
    </div>
    <?php } ?>
    <?php } ?>

</div>
