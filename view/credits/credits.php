<?php
include('model/portefeuille/portefeuillemodel.php');
include('model/offres/offremodel.php');
include('bdd/bdd.php');

$modelPortefeuille = new portefeuille($bdd);
$modelOffre = new offre($bdd);

$portefeuille = $modelPortefeuille->obtenirOuCreerPourJoueur($_SESSION['user_id']);
$soldeActuel = (int) $portefeuille['solde'];

$offres = $modelOffre->selectALLoffres();
$packGet = isset($_GET['pack']) ? (int) $_GET['pack'] : 0;
$packChoisi = $modelOffre->selectOffreParDefaut($packGet);

$packSelectionneId = $packChoisi ? (int) $packChoisi['id'] : 0;
$nouveauSolde = $packChoisi ? $soldeActuel + (int) $packChoisi['credits'] : $soldeActuel;
?>
<div class="max-w-container mx-auto px-8 py-12">

    <div class="grid grid-cols-12 gap-6 mb-10">
        <div class="col-span-12 lg:col-span-8">
            <h1 class="font-condensed font-bold uppercase text-ink leading-none mb-3 text-title-1">
                ACHETER DES CRÉDITS
            </h1>
            <p class="text-muted text-sm">
                Les crédits servent à t'inscrire aux tournois. Choisis le pack qui te convient.
            </p>
        </div>
        <div class="col-span-12 lg:col-span-4">
            <div class="border-2 border-primary p-5 shadow-hard-blue">
                <div class="font-mono text-xs text-muted uppercase tracking-widest mb-1">SOLDE ACTUEL</div>
                <div class="font-condensed font-bold text-ink leading-none text-title-1"><?= $soldeActuel ?></div>
                <div class="font-mono text-xs text-muted uppercase">CRÉDITS</div>
            </div>
        </div>
    </div>

    <?php if (!empty($_SESSION['succes_credits'])) { ?>
    <div class="mb-8 border-2 border-success bg-pale p-4 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <span class="w-3 h-3 bg-success inline-block"></span>
            <span class="font-mono text-xs uppercase tracking-widest text-ink font-bold"><?= htmlspecialchars($_SESSION['succes_credits']) ?></span>
        </div>
        <span class="font-mono text-xs text-muted uppercase">PAIEMENT SÉCURISÉ</span>
    </div>
    <?php unset($_SESSION['succes_credits']); ?>
    <?php } ?>

    <?php if (!empty($_SESSION['erreur_credits'])) { ?>
    <div class="mb-8 border-2 border-danger bg-pale p-4 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <span class="w-3 h-3 bg-danger inline-block"></span>
            <span class="font-mono text-xs uppercase tracking-widest text-danger font-bold"><?= htmlspecialchars($_SESSION['erreur_credits']) ?></span>
        </div>
    </div>
    <?php unset($_SESSION['erreur_credits']); ?>
    <?php } ?>

    <?php $num = '01'; $titre = 'CHOISIS TON PACK'; $ref = 'REF : CRD-04'; include('view/commun/titre_section.php'); ?>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-12">
        <?php foreach ($offres as $pack) { ?>
        <?php $estSelectionne = ((int) $pack['id'] === $packSelectionneId); ?>
        <div class="border-2 border-primary <?= $estSelectionne ? 'shadow-hard-blue' : '' ?> p-5 bg-offwhite relative">
            <div class="mb-4">
                <?php
                if ($pack['populaire']) {
                    $texte = 'POPULAIRE';
                    $type = 'jaune';
                } else {
                    $texte = 'PACK';
                    $type = 'contour';
                }
                include('view/commun/badge.php');
                ?>
            </div>
            <div class="font-condensed text-2xl font-bold text-ink uppercase mb-1"><?= htmlspecialchars($pack['nom']) ?></div>
            <div class="font-condensed font-bold text-ink leading-none mb-1 text-6xl"><?= (int) $pack['credits'] ?></div>
            <div class="font-mono text-xs text-muted uppercase tracking-widest mb-3">CRÉDITS</div>
            <div class="font-condensed text-2xl font-bold text-ink mb-5"><?= (float) $pack['prix'] ?> €</div>
            <a href="index.php?page=credits&pack=<?= (int) $pack['id'] ?>" class="block w-full text-center font-condensed font-bold text-sm uppercase py-3 <?= $estSelectionne ? 'bg-accent text-ink hover:bg-accent-light' : 'bg-primary text-white hover:bg-primary-light' ?> shadow-hard-ink">
                <?= $estSelectionne ? 'SÉLECTIONNÉ' : 'CHOISIR →' ?>
            </a>
        </div>
        <?php } ?>
    </div>

    <?php if ($packChoisi) { ?>
    <?php $num = '02'; $titre = 'PAIEMENT'; $ref = 'REF : CRD-06'; include('view/commun/titre_section.php'); ?>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <div class="border border-primary p-6 shadow-hard-blue">
            <div class="font-mono text-xs text-primary uppercase tracking-widest mb-5 pb-3 border-b border-primary">RÉCAPITULATIF</div>
            <div class="space-y-3">
                <div class="flex justify-between items-baseline py-2 border-b border-primary">
                    <span class="font-mono text-xs text-muted uppercase tracking-widest">PACK</span>
                    <span class="font-mono text-sm text-ink"><?= htmlspecialchars($packChoisi['nom']) ?> / <?= (int) $packChoisi['credits'] ?> crédits</span>
                </div>
                <div class="flex justify-between items-baseline py-2 border-b border-primary">
                    <span class="font-mono text-xs text-muted uppercase tracking-widest">PRIX</span>
                    <span class="font-mono text-sm text-ink"><?= (float) $packChoisi['prix'] ?> €</span>
                </div>
                <div class="flex justify-between items-baseline py-2 border-b border-primary">
                    <span class="font-mono text-xs text-muted uppercase tracking-widest">SOLDE ACTUEL</span>
                    <span class="font-mono text-sm text-ink"><?= $soldeActuel ?> crédits</span>
                </div>
                <div class="flex justify-between items-baseline py-2 pt-3">
                    <span class="font-mono text-xs text-muted uppercase tracking-widest">NOUVEAU SOLDE</span>
                    <span class="font-condensed text-4xl font-bold text-ink"><?= $nouveauSolde ?> CRÉDITS</span>
                </div>
            </div>
        </div>

        <div class="border border-primary p-6 shadow-hard-blue">
            <div class="font-mono text-xs text-primary uppercase tracking-widest mb-5 pb-3 border-b border-primary">MODE DE PAIEMENT</div>
            <form action="controller/credits/creditController.php" method="POST" class="space-y-5">
                <input type="hidden" name="action" value="acheter">
                <input type="hidden" name="pack_id" value="<?= $packSelectionneId ?>">
                <div class="space-y-3">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="radio" name="moyen" value="cb" checked>
                        <span class="flex items-center gap-2 font-mono text-xs text-ink uppercase tracking-widest">
                            <span class="w-3 h-3 bg-accent inline-block flex-shrink-0"></span>
                            Carte bancaire
                        </span>
                    </label>
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="radio" name="moyen" value="paypal">
                        <span class="font-mono text-xs text-ink uppercase tracking-widest">PayPal</span>
                    </label>
                </div>
                <div>
                    <label class="font-mono text-xs text-primary uppercase tracking-widest block mb-1">NUMÉRO DE CARTE (OPTIONNEL EN MODE TEST)</label>
                    <input type="text" name="carte" placeholder="**** **** **** ****"
                        class="w-full border-2 border-ink px-4 py-3 font-mono text-sm text-ink bg-offwhite focus:border-primary focus:outline-none tracking-widest">
                </div>
                <button type="submit" class="w-full font-condensed font-bold text-sm uppercase tracking-wide bg-accent text-ink py-4 shadow-hard-yellow hover:bg-accent-light">
                    VALIDER L'ACHAT →
                </button>
                <p class="font-mono text-xs text-muted">Paiement sécurisé. Tes crédits sont ajoutés immédiatement.</p>
            </form>
        </div>

    </div>
    <?php } ?>

</div>
