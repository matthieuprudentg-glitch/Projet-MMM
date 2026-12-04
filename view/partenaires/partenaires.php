<?php
include('model/enseigne/enseignemodel.php');
include('bdd/bdd.php');

$modelEnseigne = new enseigne($bdd);
$estAdmin = (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin');

$categories = $modelEnseigne->selectCategories();
$cat = isset($_GET['cat']) ? $_GET['cat'] : '';
if (!in_array($cat, $categories)) {
    $cat = '';
}

$tousPartenaires = $modelEnseigne->selectAcceptees();
$partenaires = $modelEnseigne->selectAcceptees($cat);
$toutesEnseignesAdmin = $estAdmin ? $modelEnseigne->selectALLenseigne() : [];
?>
<div class="max-w-container mx-auto px-8 py-12">

    <div class="grid grid-cols-12 gap-8 mb-10">
        <div class="col-span-12 lg:col-span-8">
            <h1 class="font-condensed font-bold uppercase text-ink leading-none mb-3 text-6xl">
                PARTENAIRES OFFICIELS
            </h1>
            <p class="text-muted text-sm leading-relaxed max-w-lg">
                Liste des partenaires validés sur la plateforme AGON.
            </p>
        </div>
        <div class="col-span-12 lg:col-span-4">
            <div class="border border-primary p-5 shadow-hard-blue bg-pale">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <div class="font-mono text-xs text-muted uppercase tracking-widest mb-1">PARTENAIRES</div>
                        <div class="font-condensed text-4xl font-bold text-ink"><?= count($tousPartenaires) ?></div>
                    </div>
                    <div>
                        <div class="font-mono text-xs text-muted uppercase tracking-widest mb-1">CATÉGORIES</div>
                        <div class="font-condensed text-4xl font-bold text-ink"><?= count($categories) ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php if (!empty($_SESSION['succes_partenaire'])) { ?>
    <div class="mb-8 border-2 border-success bg-pale p-4">
        <span class="font-mono text-xs uppercase tracking-widest text-ink font-bold"><?= htmlspecialchars($_SESSION['succes_partenaire']) ?></span>
    </div>
    <?php unset($_SESSION['succes_partenaire']); ?>
    <?php } ?>

    <?php if (!empty($_SESSION['erreur_partenaire'])) { ?>
    <div class="mb-8 border-2 border-danger bg-pale p-4">
        <span class="font-mono text-xs uppercase tracking-widest text-danger font-bold"><?= htmlspecialchars($_SESSION['erreur_partenaire']) ?></span>
    </div>
    <?php unset($_SESSION['erreur_partenaire']); ?>
    <?php } ?>

    <?php if ($estAdmin) { ?>
    <?php $num = '00'; $titre = 'GESTION DES PARTENAIRES'; $ref = ''; include('view/commun/titre_section.php'); ?>

    <div class="border-2 border-primary shadow-hard-blue bg-offwhite mb-12">
        <?php if (empty($toutesEnseignesAdmin)) { ?>
        <div class="p-6 font-mono text-xs text-muted uppercase tracking-widest">
            Aucun partenaire inscrit pour le moment.
        </div>
        <?php } else { ?>
        <div class="divide-y divide-primary">
            <?php foreach ($toutesEnseignesAdmin as $demande) { ?>
            <div class="p-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <?php if (!empty($demande['logo'])) { ?>
                    <div class="w-14 h-14 border border-primary bg-offwhite flex-shrink-0 overflow-hidden">
                        <img src="<?= htmlspecialchars($demande['logo']) ?>" alt="Logo" class="w-full h-full object-contain p-1">
                    </div>
                    <?php } ?>
                    <div>
                        <div class="flex items-center gap-2 flex-wrap mb-1">
                            <span class="font-condensed font-bold text-2xl uppercase text-ink"><?= htmlspecialchars($demande['nom']) ?></span>
                            <span class="font-mono text-xs uppercase px-2 py-0.5 border border-primary text-primary"><?= htmlspecialchars($demande['categorie']) ?></span>
                            <?php
                            if ($demande['statut_compte'] === 'accepte') {
                                $classeStatut = 'bg-success text-white';
                                $libelleStatut = 'ACCEPTÉ';
                            } elseif ($demande['statut_compte'] === 'refuse') {
                                $classeStatut = 'bg-danger text-white';
                                $libelleStatut = 'REFUSÉ';
                            } else {
                                $classeStatut = 'bg-accent text-ink';
                                $libelleStatut = 'EN ATTENTE';
                            }
                            ?>
                            <span class="font-mono text-xs uppercase px-2 py-0.5 <?= $classeStatut ?>"><?= $libelleStatut ?></span>
                        </div>
                        <div class="font-mono text-xs text-muted"><?= htmlspecialchars($demande['email']) ?></div>
                        <?php if (!empty($demande['description'])) { ?>
                        <p class="text-sm text-ink mt-1"><?= htmlspecialchars($demande['description']) ?></p>
                        <?php } ?>
                    </div>
                </div>
                <div class="flex items-center gap-3 flex-shrink-0">
                    <?php if ($demande['statut_compte'] !== 'accepte') { ?>
                    <form action="controller/partenaires/partenaireController.php" method="POST">
                        <input type="hidden" name="action" value="valider">
                        <input type="hidden" name="id_enseigne" value="<?= (int) $demande['id'] ?>">
                        <button type="submit" class="font-condensed font-bold text-sm uppercase tracking-wide bg-success text-white px-5 py-2 shadow-hard-ink">
                            ACCEPTER
                        </button>
                    </form>
                    <?php } ?>
                    <?php if ($demande['statut_compte'] !== 'refuse') { ?>
                    <form action="controller/partenaires/partenaireController.php" method="POST">
                        <input type="hidden" name="action" value="refuser">
                        <input type="hidden" name="id_enseigne" value="<?= (int) $demande['id'] ?>">
                        <button type="submit" class="font-condensed font-bold text-sm uppercase tracking-wide bg-danger text-white px-5 py-2 shadow-hard-ink">
                            REFUSER
                        </button>
                    </form>
                    <?php } ?>
                </div>
            </div>
            <?php } ?>
        </div>
        <?php } ?>
    </div>
    <?php } ?>

    <?php $num = '01'; $titre = 'PARTENAIRES ACCRÉDITÉS'; $ref = ''; include('view/commun/titre_section.php'); ?>

    <div class="flex flex-wrap gap-2 mb-8">
        <a href="index.php?page=partenaires" class="font-mono text-xs uppercase tracking-widest px-4 py-2 border border-primary <?= $cat === '' ? 'bg-primary text-white font-bold' : 'text-ink bg-offwhite hover:bg-pale' ?>">
            Tous (<?= count($tousPartenaires) ?>)
        </a>
        <?php foreach ($categories as $categorie) { ?>
        <a href="index.php?page=partenaires&cat=<?= urlencode($categorie) ?>" class="font-mono text-xs uppercase tracking-widest px-4 py-2 border border-primary <?= $cat === $categorie ? 'bg-primary text-white font-bold' : 'text-ink bg-offwhite hover:bg-pale' ?>">
            <?= htmlspecialchars($categorie) ?>
        </a>
        <?php } ?>
    </div>

    <?php if (empty($partenaires)) { ?>
    <div class="border border-primary bg-pale p-8 font-mono text-xs text-muted uppercase tracking-widest">
        Aucun partenaire pour le moment.
    </div>
    <?php } else { ?>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
        <?php foreach ($partenaires as $partenaire) { ?>
        <div class="border border-primary p-6 shadow-hard-ink flex flex-col justify-between bg-offwhite">
            <div>
                <div class="mb-4">
                    <span class="font-mono text-xs uppercase tracking-widest px-2 py-0.5 bg-primary text-white border border-primary">
                        <?= htmlspecialchars($partenaire['categorie']) ?>
                    </span>
                </div>
                <div class="flex items-center gap-4 mb-3">
                    <?php if (!empty($partenaire['logo'])) { ?>
                    <div class="w-14 h-14 border border-primary bg-offwhite flex-shrink-0 overflow-hidden">
                        <img src="<?= htmlspecialchars($partenaire['logo']) ?>" alt="Logo" class="w-full h-full object-contain p-1">
                    </div>
                    <?php } ?>
                    <h3 class="font-condensed font-bold uppercase leading-tight text-3xl text-ink">
                        <?= htmlspecialchars($partenaire['nom']) ?>
                    </h3>
                </div>
                <?php if (!empty($partenaire['description'])) { ?>
                <p class="text-sm leading-relaxed text-ink"><?= htmlspecialchars($partenaire['description']) ?></p>
                <?php } ?>
            </div>
        </div>
        <?php } ?>
    </div>
    <?php } ?>

</div>
