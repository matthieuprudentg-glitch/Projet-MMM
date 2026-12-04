<?php
include('model/portefeuille/portefeuillemodel.php');
include('model/mouvement_credit/mouvementcreditmodel.php');
include('model/enseigne/enseignemodel.php');
include('model/tournoi/tournoimodel.php');
include('model/inscription/inscriptionmodel.php');
include('model/resultat/resultatmodel.php');
include('bdd/bdd.php');

$nomAffiche = isset($_SESSION['user_nom']) ? $_SESSION['user_nom'] : 'Utilisateur';
$roleConnecte = isset($_SESSION['user_role']) ? $_SESSION['user_role'] : 'joueur';
$roleAffiche = strtoupper($roleConnecte);
$initialesProfil = mb_strtoupper(mb_substr($nomAffiche, 0, 2, 'UTF-8'), 'UTF-8');

$modelPortefeuille = new portefeuille($bdd);
$modelMouvement = new mouvement_credit($bdd);
$modelEnseigne = new enseigne($bdd);
$modelTournoi = new tournoi($bdd);
$modelInscription = new inscription($bdd);
$modelResultat = new resultat($bdd);

$soldeProfil = 0;
$mouvements = [];
$enseigneProfil = null;
$mesTournoisCrees = $modelTournoi->selectByOrganisateur($roleConnecte, $_SESSION['user_id']);
$mesInscriptions = [];
$historiqueTournois = [];
$nbVictoires = 0;

if ($roleConnecte === 'joueur') {
    $portefeuille = $modelPortefeuille->obtenirOuCreerPourJoueur($_SESSION['user_id']);
    $soldeProfil = (int) $portefeuille['solde'];
    $mouvements = $modelMouvement->selectByPortefeuille($portefeuille['id']);
    $mesInscriptions = $modelInscription->selectByJoueur($_SESSION['user_id']);
    $historiqueTournois = $modelResultat->selectHistoriqueJoueur($_SESSION['user_id']);
    $nbVictoires = $modelResultat->compterVictoiresJoueur($_SESSION['user_id']);
} elseif ($roleConnecte === 'partenaire') {
    $enseigneProfil = $modelEnseigne->selectenseigne($_SESSION['user_id']);
    $portefeuille = $modelPortefeuille->selectByEnseigne($_SESSION['user_id']);
    if ($portefeuille) {
        $soldeProfil = (int) $portefeuille['solde'];
        $mouvements = $modelMouvement->selectByPortefeuille($portefeuille['id']);
    }
}
?>
<div class="max-w-container mx-auto px-8 py-12">

    <?php if (!empty($_SESSION['succes_profil'])) { ?>
    <div class="mb-6 border-2 border-success bg-pale p-4 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <span class="w-3 h-3 bg-success inline-block"></span>
            <span class="font-mono text-xs uppercase tracking-widest text-ink font-bold"><?= htmlspecialchars($_SESSION['succes_profil']) ?></span>
        </div>
    </div>
    <?php unset($_SESSION['succes_profil']); ?>
    <?php } ?>

    <?php if (!empty($_SESSION['erreur_profil'])) { ?>
    <div class="mb-6 border-2 border-danger bg-pale p-4 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <span class="w-3 h-3 bg-danger inline-block"></span>
            <span class="font-mono text-xs uppercase tracking-widest text-danger font-bold"><?= htmlspecialchars($_SESSION['erreur_profil']) ?></span>
        </div>
    </div>
    <?php unset($_SESSION['erreur_profil']); ?>
    <?php } ?>

    <div class="grid grid-cols-12 gap-6 mb-8">

        <div class="col-span-12 lg:col-span-8">
            <div class="flex items-start gap-6">
                <div class="w-24 h-24 bg-primary flex items-center justify-center flex-shrink-0 shadow-hard-blue border-2 border-primary overflow-hidden">
                    <?php if ($roleConnecte === 'partenaire' && !empty($enseigneProfil['logo'])) { ?>
                    <img src="<?= htmlspecialchars($enseigneProfil['logo']) ?>" alt="Logo" class="w-full h-full object-contain p-1 bg-offwhite">
                    <?php } else { ?>
                    <span class="font-condensed font-bold text-4xl text-white uppercase"><?= htmlspecialchars($initialesProfil) ?></span>
                    <?php } ?>
                </div>
                <div>
                    <h1 class="font-condensed font-bold uppercase text-ink leading-none mb-3 text-6xl">
                        <?= htmlspecialchars($nomAffiche) ?>
                    </h1>
                    <div class="flex gap-2 flex-wrap">
                        <?php $texte = $roleAffiche; $type = 'encre'; include('view/commun/badge.php'); ?>
                        <?php if ($roleConnecte === 'partenaire' && $enseigneProfil) { ?>
                            <?php $texte = strtoupper($enseigneProfil['statut_compte']); $type = $enseigneProfil['statut_compte'] === 'accepte' ? 'jaune' : 'contour'; include('view/commun/badge.php'); ?>
                        <?php } else { ?>
                            <?php $texte = 'CRÉATEUR DE TOURNOI'; $type = 'contour'; include('view/commun/badge.php'); ?>
                        <?php } ?>
                    </div>
                    <?php if ($roleConnecte === 'partenaire' && !empty($enseigneProfil['description'])) { ?>
                    <p class="text-sm text-muted mt-3 max-w-xl"><?= htmlspecialchars($enseigneProfil['description']) ?></p>
                    <?php } ?>
                </div>
            </div>
        </div>

        <!-- Solde de credits -->
        <div class="col-span-12 lg:col-span-4">
            <div class="border-2 border-primary p-5 shadow-hard-blue h-full flex flex-col justify-between">
                <div>
                    <div class="font-mono text-xs text-muted uppercase tracking-widest mb-1">SOLDE DE CRÉDITS</div>
                    <div class="font-condensed font-bold text-ink leading-none text-title-1"><?= $soldeProfil ?></div>
                    <div class="font-mono text-xs text-muted uppercase mb-4">CRÉDITS</div>
                </div>
                <?php if ($roleConnecte === 'joueur') { ?>
                <a href="index.php?page=credits" class="block w-full text-center font-condensed font-bold text-sm uppercase bg-accent text-ink py-3 shadow-hard-yellow hover:bg-accent-light">
                    ACHETER DES CRÉDITS →
                </a>
                <?php } ?>
            </div>
        </div>

    </div>

    <?php if ($roleConnecte === 'partenaire') { ?>
    <div class="grid grid-cols-1 md:grid-cols-2 border border-primary mb-10">
        <div class="p-5 border-b md:border-b-0 md:border-r border-primary">
            <div class="font-mono text-xs text-muted uppercase tracking-widest mb-1">TOURNOIS CRÉÉS</div>
            <div class="font-condensed text-5xl font-bold text-ink leading-none"><?= count($mesTournoisCrees) ?></div>
        </div>
        <div class="p-5">
            <div class="font-mono text-xs text-muted uppercase tracking-widest mb-1">STATUT PARTENAIRE</div>
            <div class="font-condensed text-4xl font-bold text-primary uppercase leading-none">
                <?= $enseigneProfil ? htmlspecialchars($enseigneProfil['statut_compte']) : 'EN ATTENTE' ?>
            </div>
        </div>
    </div>
    <?php } else { ?>
    <div class="grid grid-cols-2 md:grid-cols-4 border border-primary mb-10">
        <div class="p-5 border-r border-primary">
            <div class="font-mono text-xs text-muted uppercase tracking-widest mb-1">TOURNOIS JOUÉS</div>
            <div class="font-condensed text-5xl font-bold text-ink leading-none"><?= count($mesInscriptions) ?></div>
        </div>
        <div class="p-5 border-r border-primary">
            <div class="font-mono text-xs text-muted uppercase tracking-widest mb-1">VICTOIRES</div>
            <div class="font-condensed text-5xl font-bold text-ink leading-none"><?= $nbVictoires ?></div>
        </div>
        <div class="p-5 border-r border-primary border-t md:border-t-0">
            <div class="font-mono text-xs text-muted uppercase tracking-widest mb-1">CLASSEMENT</div>
            <div class="font-condensed text-5xl font-bold text-ink leading-none">-</div>
        </div>
        <div class="p-5 border-t md:border-t-0 border-primary">
            <div class="font-mono text-xs text-muted uppercase tracking-widest mb-1">TOURNOIS CRÉÉS</div>
            <div class="font-condensed text-5xl font-bold text-ink leading-none"><?= count($mesTournoisCrees) ?></div>
        </div>
    </div>
    <?php } ?>

    <!-- Tableau de bord -->
    <?php $num = '01'; $titre = 'TABLEAU DE BORD'; $ref = 'REF : DSH-01'; include('view/commun/titre_section.php'); ?>

    <div class="space-y-6">

            <?php if ($roleConnecte !== 'partenaire') { ?>
            <!-- Prochains tournois : donnees factices a remplacer plus tard par la BDD -->
            <div class="border border-primary shadow-hard-blue">
                <div class="px-5 py-3 border-b border-primary bg-pale">
                    <span class="font-mono text-xs text-primary uppercase tracking-widest">PROCHAINS TOURNOIS</span>
                </div>
                <div class="overflow-x-auto">
                    <!-- Tableau des inscriptions aux prochains tournois -->
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-primary">
                                <th class="text-left px-5 py-2 font-mono text-xs text-muted uppercase tracking-widest">TOURNOI</th>
                                <th class="text-left px-5 py-2 font-mono text-xs text-muted uppercase tracking-widest">DATE</th>
                                <th class="text-left px-5 py-2 font-mono text-xs text-muted uppercase tracking-widest">STATUT</th>
                                <th class="text-left px-5 py-2 font-mono text-xs text-muted uppercase tracking-widest">COÛT</th>
                                <th class="text-left px-5 py-2 font-mono text-xs text-muted uppercase tracking-widest">ACTION</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($mesInscriptions)) { ?>
                            <tr>
                                <td colspan="5" class="px-5 py-4 font-mono text-xs text-muted uppercase">Aucune inscription à un tournoi pour le moment.</td>
                            </tr>
                            <?php } else { ?>
                            <?php foreach ($mesInscriptions as $insc) { ?>
                            <?php $peutAnnuler = ($insc['tournoi_statut'] !== 'termine' && (strtotime($insc['date_debut']) - time()) >= 24 * 3600); ?>
                            <tr class="border-b border-primary last:border-b-0 hover:bg-pale">
                                <td class="px-5 py-3 font-condensed font-bold text-ink text-lg"><?= htmlspecialchars($insc['jeu_nom'] . ' - ' . $insc['tournoi_nom']) ?></td>
                                <td class="px-5 py-3 font-mono text-xs text-ink"><?= date('d-m-Y', strtotime($insc['date_debut'])) ?></td>
                                <td class="px-5 py-3 font-mono text-xs text-muted uppercase"><?= htmlspecialchars($insc['tournoi_statut'] ?: 'Ouvert') ?></td>
                                <td class="px-5 py-3 font-mono text-xs text-ink"><?= (int) $insc['prix_acces'] ?> crédits</td>
                                <td class="px-5 py-3">
                                    <?php if ($insc['tournoi_statut'] !== 'termine') { ?>
                                        <?php if ($peutAnnuler) { ?>
                                        <form action="controller/tournois/tournoiController.php" method="POST" onsubmit="return confirm('Annuler votre inscription et récupérer vos crédits ?');">
                                            <input type="hidden" name="action" value="desinscrire">
                                            <input type="hidden" name="id_tournoi" value="<?= (int) $insc['id_tournoi'] ?>">
                                            <input type="hidden" name="retour" value="profil">
                                            <button type="submit" class="font-mono text-xs uppercase underline text-danger">Annuler</button>
                                        </form>
                                        <?php } else { ?>
                                        <button type="button" disabled title="Annulation impossible à moins de 24h du début du tournoi" class="font-mono text-xs uppercase text-muted opacity-60 cursor-not-allowed">Annuler</button>
                                        <?php } ?>
                                    <?php } else { ?>
                                    <span class="font-mono text-xs text-muted uppercase">-</span>
                                    <?php } ?>
                                </td>
                            </tr>
                            <?php } ?>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php } ?>

            <?php if ($roleConnecte === 'joueur') { ?>
            <div class="border border-primary shadow-hard-blue">
                <div class="px-5 py-3 border-b border-primary bg-pale">
                    <span class="font-mono text-xs text-primary uppercase tracking-widest">HISTORIQUE DES TOURNOIS</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-primary">
                                <th class="text-left px-5 py-2 font-mono text-xs text-muted uppercase tracking-widest">TOURNOI</th>
                                <th class="text-left px-5 py-2 font-mono text-xs text-muted uppercase tracking-widest">DATE</th>
                                <th class="text-left px-5 py-2 font-mono text-xs text-muted uppercase tracking-widest">RANG</th>
                                <th class="text-left px-5 py-2 font-mono text-xs text-muted uppercase tracking-widest">GAIN</th>
                                <th class="text-left px-5 py-2 font-mono text-xs text-muted uppercase tracking-widest">CLASSEMENT</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($historiqueTournois)) { ?>
                            <tr>
                                <td colspan="5" class="px-5 py-4 font-mono text-xs text-muted uppercase">Aucun résultat de tournoi pour le moment.</td>
                            </tr>
                            <?php } else { ?>
                            <?php foreach ($historiqueTournois as $hist) { ?>
                            <tr class="border-b border-primary last:border-b-0 hover:bg-pale">
                                <td class="px-5 py-3 font-condensed font-bold text-ink text-lg"><?= htmlspecialchars($hist['jeu_nom'] . ' - ' . $hist['tournoi_nom']) ?></td>
                                <td class="px-5 py-3 font-mono text-xs text-ink"><?= date('d-m-Y', strtotime($hist['date_debut'])) ?></td>
                                <td class="px-5 py-3 font-condensed font-bold text-xl text-primary">#<?= (int) $hist['classement'] ?></td>
                                <td class="px-5 py-3 font-condensed font-bold text-lg text-success">+<?= (int) $hist['gain_credit'] ?></td>
                                <td class="px-5 py-3">
                                    <a href="index.php?page=classement&id_tournoi=<?= (int) $hist['id_tournoi'] ?>" class="font-mono text-xs text-primary uppercase underline">Voir</a>
                                </td>
                            </tr>
                            <?php } ?>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php } ?>

            <!-- Mes tournois crees : donnees factices a remplacer plus tard par la BDD -->
            <div class="border border-primary shadow-hard-blue">
                <div class="px-5 py-3 border-b border-primary bg-pale">
                    <span class="font-mono text-xs text-primary uppercase tracking-widest">MES TOURNOIS CRÉÉS</span>
                </div>
                <div class="overflow-x-auto">
                    <!-- Tableau des tournois organises par le joueur -->
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-primary">
                                <th class="text-left px-5 py-2 font-mono text-xs text-muted uppercase tracking-widest">NOM</th>
                                <th class="text-left px-5 py-2 font-mono text-xs text-muted uppercase tracking-widest">DATE</th>
                                <th class="text-left px-5 py-2 font-mono text-xs text-muted uppercase tracking-widest">PARTICIPANTS</th>
                                <th class="text-left px-5 py-2 font-mono text-xs text-muted uppercase tracking-widest">STATUT</th>
                                <th class="text-left px-5 py-2 font-mono text-xs text-muted uppercase tracking-widest">ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($mesTournoisCrees)) { ?>
                            <tr>
                                <td colspan="5" class="px-5 py-4 font-mono text-xs text-muted uppercase">Aucun tournoi créé pour le moment.</td>
                            </tr>
                            <?php } else { ?>
                            <?php foreach ($mesTournoisCrees as $tc) { ?>
                            <tr class="border-b border-primary last:border-b-0 hover:bg-pale">
                                <td class="px-5 py-3 font-condensed font-bold text-ink text-lg"><?= htmlspecialchars($tc['nom']) ?></td>
                                <td class="px-5 py-3 font-mono text-xs text-ink"><?= date('d-m-Y', strtotime($tc['date_debut'])) ?></td>
                                <td class="px-5 py-3 font-mono text-xs text-ink"><?= (int) $tc['nb_inscrits'] ?> / <?= (int) $tc['nb_place'] ?></td>
                                <td class="px-5 py-3">
                                    <?php
                                    $texte = strtoupper($tc['statut'] ?: 'OUVERT');
                                    $type = ($tc['statut'] === 'termine') ? 'encre' : 'jaune';
                                    include('view/commun/badge.php');
                                    ?>
                                </td>
                                <td class="px-5 py-3 font-mono text-xs uppercase flex items-center gap-3">
                                    <?php $peutModifierTc = $modelTournoi->peutModifier($tc, $roleConnecte, $_SESSION['user_id']); ?>
                                    <?php if ($peutModifierTc) { ?>
                                    <a href="index.php?page=gerer_tournoi&id_tournoi=<?= (int) $tc['id'] ?>" class="text-primary underline">Gérer</a>
                                    <?php } ?>
                                    <a href="index.php?page=classement&id_tournoi=<?= (int) $tc['id'] ?>" class="text-ink underline">Classement</a>
                                    <?php if ($peutModifierTc) { ?>
                                        <?php if ($tc['statut'] === 'termine') { ?>
                                        <form action="controller/tournois/tournoiController.php" method="POST" onsubmit="if (!confirm('Supprimer ce tournoi terminé ?')) { return false; } this.querySelector('input[name=rembourser]').value = confirm('Voulez-vous rembourser les joueurs inscrits et les frais de création ? (OK = Oui, Annuler = Non)') ? '1' : '0'; return true;" class="inline">
                                            <input type="hidden" name="action" value="supprimer">
                                            <input type="hidden" name="id_tournoi" value="<?= (int) $tc['id'] ?>">
                                            <input type="hidden" name="retour" value="profil">
                                            <input type="hidden" name="rembourser" value="0">
                                            <button type="submit" class="text-danger uppercase underline">Supprimer</button>
                                        </form>
                                        <?php } else { ?>
                                        <form action="controller/tournois/tournoiController.php" method="POST" onsubmit="return confirm('Supprimer ce tournoi et rembourser tous les joueurs inscrits ?');" class="inline">
                                            <input type="hidden" name="action" value="supprimer">
                                            <input type="hidden" name="id_tournoi" value="<?= (int) $tc['id'] ?>">
                                            <input type="hidden" name="retour" value="profil">
                                            <button type="submit" class="text-danger uppercase underline">Supprimer</button>
                                        </form>
                                        <?php } ?>
                                    <?php } ?>
                                </td>
                            </tr>
                            <?php } ?>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Historique des credits : donnees factices a remplacer plus tard par la BDD -->
            <div class="border border-primary shadow-hard-blue">
                <div class="px-5 py-3 border-b border-primary bg-pale">
                    <span class="font-mono text-xs text-primary uppercase tracking-widest">HISTORIQUE DES CRÉDITS</span>
                </div>
                <div class="overflow-x-auto">
                    <!-- Tableau des mouvements de credits (gains en vert, depenses en rouge) -->
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-primary">
                                <th class="text-left px-5 py-2 font-mono text-xs text-muted uppercase tracking-widest">DATE</th>
                                <th class="text-left px-5 py-2 font-mono text-xs text-muted uppercase tracking-widest">OPÉRATION</th>
                                <th class="text-left px-5 py-2 font-mono text-xs text-muted uppercase tracking-widest">MONTANT</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($mouvements)) { ?>
                            <tr>
                                <td colspan="3" class="px-5 py-4 font-mono text-xs text-muted uppercase">Aucun mouvement de crédit pour le moment.</td>
                            </tr>
                            <?php } else { ?>
                            <?php foreach ($mouvements as $mvt) { ?>
                            <?php
                            $estPositif = ($mvt['montant'] >= 0);
                            $signe = $estPositif ? '+' : '';
                            $classeCouleur = $estPositif ? 'text-success' : 'text-danger';
                            $dateFormatee = date('d-m-Y', strtotime($mvt['date_mouvement']));
                            ?>
                            <tr class="border-b border-primary last:border-b-0 hover:bg-pale">
                                <td class="px-5 py-3 font-condensed font-bold text-ink text-lg"><?= $dateFormatee ?></td>
                                <td class="px-5 py-3 text-sm text-ink"><?= htmlspecialchars($mvt['description']) ?></td>
                                <td class="px-5 py-3 font-condensed font-bold text-xl <?= $classeCouleur ?>"><?= $signe . (int) $mvt['montant'] ?></td>
                            </tr>
                            <?php } ?>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <?php if ($roleConnecte === 'partenaire' && $enseigneProfil) { ?>
            <div class="border border-primary shadow-hard-blue">
                <div class="px-5 py-3 border-b border-primary bg-pale">
                    <span class="font-mono text-xs text-primary uppercase tracking-widest">PARAMÈTRES PARTENAIRE</span>
                </div>
                <form action="controller/partenaires/partenaireController.php" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
                    <input type="hidden" name="action" value="modifier_profil">
                    <div>
                        <label class="font-mono text-xs text-primary uppercase tracking-widest block mb-1">CATÉGORIE</label>
                        <select name="categorie" class="w-full border-2 border-ink px-4 py-3 font-sans text-sm text-ink bg-offwhite focus:border-primary focus:outline-none">
                            <option value="sponsor" <?= $enseigneProfil['categorie'] === 'sponsor' ? 'selected' : '' ?>>Sponsor</option>
                            <option value="editeur" <?= $enseigneProfil['categorie'] === 'editeur' ? 'selected' : '' ?>>Éditeur</option>
                            <option value="plateforme" <?= $enseigneProfil['categorie'] === 'plateforme' ? 'selected' : '' ?>>Plateforme</option>
                            <option value="media" <?= $enseigneProfil['categorie'] === 'media' ? 'selected' : '' ?>>Média</option>
                            <option value="evenement" <?= $enseigneProfil['categorie'] === 'evenement' ? 'selected' : '' ?>>Événement</option>
                        </select>
                    </div>
                    <div>
                        <label class="font-mono text-xs text-primary uppercase tracking-widest block mb-1">DESCRIPTION</label>
                        <textarea name="description" rows="3" placeholder="Présentation de votre enseigne"
                            class="w-full border-2 border-ink px-4 py-3 font-sans text-sm text-ink bg-offwhite focus:border-primary focus:outline-none"><?= htmlspecialchars($enseigneProfil['description'] ?? '') ?></textarea>
                    </div>
                    <div>
                        <label class="font-mono text-xs text-primary uppercase tracking-widest block mb-1">NOUVEAU LOGO (OPTIONNEL)</label>
                        <input type="file" name="logo" accept="image/*"
                            class="w-full border-2 border-ink px-4 py-2 font-sans text-sm text-ink bg-offwhite focus:border-primary focus:outline-none">
                    </div>
                    <button type="submit" class="font-condensed font-bold text-sm uppercase tracking-wide bg-primary text-white px-6 py-3 shadow-hard-ink hover:bg-primary-light">
                        ENREGISTRER LES MODIFICATIONS →
                    </button>
                </form>
            </div>
            <?php } ?>

    </div>

</div>
