<?php
include('model/tournoi/tournoimodel.php');
include('model/inscription/inscriptionmodel.php');
include('model/resultat/resultatmodel.php');
include('bdd/bdd.php');

$modelTournoi = new tournoi($bdd);
$modelInscription = new inscription($bdd);
$modelResultat = new resultat($bdd);

$id_tournoi = isset($_GET['id_tournoi']) ? (int) $_GET['id_tournoi'] : 0;
$tournoi = $modelTournoi->selectDetailTournoi($id_tournoi);
$estAutorise = false;

if ($tournoi && isset($_SESSION['user_id'])) {
    $estAutorise = $modelTournoi->peutModifier($tournoi, $_SESSION['user_role'], $_SESSION['user_id']);
}

$inscriptions = $tournoi ? $modelInscription->selectByTournoi($id_tournoi) : [];
$cagnotte = $tournoi ? $modelTournoi->calculerCagnotteMax($tournoi, count($inscriptions)) : ['base' => 0, 'pourcentage' => 0, 'bonus' => 0, 'max' => 0];

$defaut1 = (int) floor($cagnotte['max'] * 0.50);
$defaut2 = (int) floor($cagnotte['max'] * 0.30);
$defaut3 = $cagnotte['max'] - $defaut1 - $defaut2;
?>
<div class="max-w-container mx-auto px-8 py-12">

    <?php if (!$tournoi || !$estAutorise) { ?>
    <div class="border-2 border-danger bg-pale p-8 space-y-4">
        <div class="font-condensed font-bold text-3xl uppercase text-danger">ACCÈS REFUSÉ OU TOURNOI INTROUVABLE</div>
        <a href="index.php?page=tournois" class="inline-block font-condensed font-bold text-sm uppercase bg-primary text-white px-6 py-3 shadow-hard-ink">
            RETOUR AUX TOURNOIS
        </a>
    </div>
    <?php } else { ?>

    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10">
        <div>
            <div class="font-mono text-xs text-primary uppercase tracking-widest mb-2"><?= htmlspecialchars($tournoi['jeu_nom']) ?></div>
            <h1 class="font-condensed font-bold uppercase text-ink leading-none mb-2 text-6xl">
                GÉRER : <?= htmlspecialchars($tournoi['nom']) ?>
            </h1>
            <p class="text-muted text-sm">
                Configure la répartition des crédits du top 3 et saisis le classement des joueurs inscrits.
            </p>
        </div>
        <div class="flex items-center gap-3 flex-wrap flex-shrink-0">
            <a href="index.php?page=classement&id_tournoi=<?= (int) $tournoi['id'] ?>" class="font-condensed font-bold text-sm uppercase tracking-wide border-2 border-ink text-ink px-6 py-3 shadow-hard-ink hover:bg-ink hover:text-white inline-block">
                VOIR LE CLASSEMENT →
            </a>
            <?php if ($tournoi['statut'] === 'termine') { ?>
            <form action="controller/tournois/tournoiController.php" method="POST" onsubmit="if (!confirm('Supprimer ce tournoi terminé ?')) { return false; } this.querySelector('input[name=rembourser]').value = confirm('Voulez-vous rembourser les joueurs inscrits et les frais de création ? (OK = Oui, Annuler = Non)') ? '1' : '0'; return true;">
                <input type="hidden" name="action" value="supprimer">
                <input type="hidden" name="id_tournoi" value="<?= (int) $tournoi['id'] ?>">
                <input type="hidden" name="retour" value="tournois">
                <input type="hidden" name="rembourser" value="0">
                <button type="submit" class="font-condensed font-bold text-sm uppercase tracking-wide bg-danger text-white px-6 py-3 shadow-hard-ink">
                    SUPPRIMER LE TOURNOI
                </button>
            </form>
            <?php } else { ?>
            <form action="controller/tournois/tournoiController.php" method="POST" onsubmit="return confirm('Supprimer ce tournoi et rembourser tous les joueurs inscrits ?');">
                <input type="hidden" name="action" value="supprimer">
                <input type="hidden" name="id_tournoi" value="<?= (int) $tournoi['id'] ?>">
                <input type="hidden" name="retour" value="tournois">
                <button type="submit" class="font-condensed font-bold text-sm uppercase tracking-wide bg-danger text-white px-6 py-3 shadow-hard-ink">
                    SUPPRIMER LE TOURNOI
                </button>
            </form>
            <?php } ?>
        </div>
    </div>

    <?php if (!empty($_SESSION['erreur_resultats'])) { ?>
    <div class="mb-8 border-2 border-danger bg-pale p-4">
        <span class="font-mono text-xs uppercase tracking-widest text-danger font-bold"><?= htmlspecialchars($_SESSION['erreur_resultats']) ?></span>
    </div>
    <?php unset($_SESSION['erreur_resultats']); ?>
    <?php } ?>

    <div class="grid grid-cols-2 md:grid-cols-4 border border-primary mb-10 bg-pale">
        <div class="p-5 border-r border-primary">
            <div class="font-mono text-xs text-muted uppercase tracking-widest mb-1">JOUEURS INSCRITS</div>
            <div class="font-condensed text-4xl font-bold text-ink"><?= count($inscriptions) ?></div>
        </div>
        <div class="p-5 border-r border-primary">
            <div class="font-mono text-xs text-muted uppercase tracking-widest mb-1">BASE (CASHPRIZE + INSCRIPTIONS)</div>
            <div class="font-condensed text-4xl font-bold text-ink"><?= $cagnotte['base'] ?></div>
        </div>
        <div class="p-5 border-r border-primary border-t md:border-t-0">
            <div class="font-mono text-xs text-muted uppercase tracking-widest mb-1">BONUS (+<?= $cagnotte['pourcentage'] ?>%)</div>
            <div class="font-condensed text-4xl font-bold text-primary">+<?= $cagnotte['bonus'] ?></div>
        </div>
        <div class="p-5 border-t md:border-t-0 border-primary">
            <div class="font-mono text-xs text-muted uppercase tracking-widest mb-1">MAX TOP 3 À DISTRIBUER</div>
            <div class="font-condensed text-4xl font-bold text-success"><?= $cagnotte['max'] ?> CRÉDITS</div>
        </div>
    </div>

    <?php if (empty($inscriptions)) { ?>
    <div class="border border-primary bg-pale p-8 font-mono text-xs text-muted uppercase tracking-widest">
        Aucun joueur inscrit à ce tournoi pour le moment.
    </div>
    <?php } else { ?>

    <form action="controller/tournois/tournoiController.php" method="POST" class="space-y-10">
        <input type="hidden" name="action" value="enregistrer_resultats">
        <input type="hidden" name="id_tournoi" value="<?= (int) $tournoi['id'] ?>">

        <div>
            <?php $num = '01'; $titre = 'BARÈME DE CRÉDITS (TOP 3)'; $ref = ''; include('view/commun/titre_section.php'); ?>

            <div class="border-2 border-primary p-6 shadow-hard-blue bg-offwhite space-y-5">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    <div>
                        <label class="font-mono text-xs text-primary uppercase tracking-widest block mb-1">1RE PLACE (CRÉDITS)</label>
                        <input type="number" name="credits_1" id="credits-1" min="0" value="<?= $defaut1 ?>"
                            class="w-full border-2 border-ink px-4 py-3 font-sans text-sm text-ink bg-offwhite focus:border-primary focus:outline-none">
                    </div>
                    <div>
                        <label class="font-mono text-xs text-primary uppercase tracking-widest block mb-1">2E PLACE (CRÉDITS)</label>
                        <input type="number" name="credits_2" id="credits-2" min="0" value="<?= $defaut2 ?>"
                            class="w-full border-2 border-ink px-4 py-3 font-sans text-sm text-ink bg-offwhite focus:border-primary focus:outline-none">
                    </div>
                    <div>
                        <label class="font-mono text-xs text-primary uppercase tracking-widest block mb-1">3E PLACE (CRÉDITS)</label>
                        <input type="number" name="credits_3" id="credits-3" min="0" value="<?= $defaut3 ?>"
                            class="w-full border-2 border-ink px-4 py-3 font-sans text-sm text-ink bg-offwhite focus:border-primary focus:outline-none">
                    </div>
                </div>
                <div class="flex flex-wrap items-center justify-between gap-4 pt-3 border-t border-primary font-mono text-xs uppercase tracking-widest">
                    <span id="resume-bareme" class="text-ink font-bold">TOTAL TOP 3 : <?= $defaut1 + $defaut2 + $defaut3 ?> / <?= $cagnotte['max'] ?> CRÉDITS</span>
                    <span class="text-muted"><?= $cagnotte['base'] > 0 ? 'HORS TOP 3 : 25 CRÉDITS DE PARTICIPATION' : 'TOURNOI GRATUIT : 0 CRÉDIT DE PARTICIPATION' ?></span>
                </div>
            </div>
        </div>

        <div>
            <?php $num = '02'; $titre = 'SAISIE DES CLASSEMENTS'; $ref = ''; include('view/commun/titre_section.php'); ?>

            <div class="border-2 border-primary shadow-hard-blue bg-offwhite overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-primary bg-pale">
                            <th class="text-left px-5 py-3 font-mono text-xs text-primary uppercase tracking-widest">JOUEUR</th>
                            <th class="text-left px-5 py-3 font-mono text-xs text-primary uppercase tracking-widest">DATE D'INSCRIPTION</th>
                            <th class="text-left px-5 py-3 font-mono text-xs text-primary uppercase tracking-widest">CLASSEMENT FINAL (RANG)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $rangParDefaut = 1; ?>
                        <?php foreach ($inscriptions as $insc) { ?>
                        <?php
                        $resExistant = $modelResultat->selectByInscription($insc['id']);
                        $valeurRang = $resExistant ? (int) $resExistant['classement'] : $rangParDefaut;
                        $rangParDefaut++;
                        ?>
                        <tr class="border-b border-primary last:border-b-0">
                            <td class="px-5 py-3 font-condensed font-bold text-xl text-ink uppercase">
                                <?= htmlspecialchars($insc['pseudo']) ?>
                            </td>
                            <td class="px-5 py-3 font-mono text-xs text-muted">
                                <?= date('d-m-Y H:i', strtotime($insc['date_inscription'])) ?>
                            </td>
                            <td class="px-5 py-3">
                                <input type="number" name="classement[<?= (int) $insc['id'] ?>]" min="1" value="<?= $valeurRang ?>"
                                    class="w-28 border-2 border-ink px-3 py-2 font-mono text-sm text-ink bg-offwhite focus:border-primary focus:outline-none">
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

        <button type="submit" class="w-full font-condensed font-bold text-base uppercase tracking-wide bg-accent text-ink py-4 shadow-hard-yellow hover:bg-accent-light">
            ENREGISTRER LES RÉSULTATS ET DISTRIBUER LES CRÉDITS →
        </button>
    </form>

    <script>
    var maxCredits = <?= (int) $cagnotte['max'] ?>;
    var c1 = document.getElementById('credits-1');
    var c2 = document.getElementById('credits-2');
    var c3 = document.getElementById('credits-3');
    var resume = document.getElementById('resume-bareme');

    function mettreAJourTotal() {
        var total = (parseInt(c1.value) || 0) + (parseInt(c2.value) || 0) + (parseInt(c3.value) || 0);
        resume.textContent = 'TOTAL TOP 3 : ' + total + ' / ' + maxCredits + ' CRÉDITS';
        if (total > maxCredits) {
            resume.classList.remove('text-ink');
            resume.classList.add('text-danger');
        } else {
            resume.classList.remove('text-danger');
            resume.classList.add('text-ink');
        }
    }

    c1.addEventListener('input', mettreAJourTotal);
    c2.addEventListener('input', mettreAJourTotal);
    c3.addEventListener('input', mettreAJourTotal);
    </script>

    <?php } ?>
    <?php } ?>

</div>
