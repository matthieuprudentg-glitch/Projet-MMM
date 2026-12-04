<?php
include('model/enseigne/enseignemodel.php');
include('bdd/bdd.php');

$modelEnseigne = new enseigne($bdd);

$roleConnecte = $_SESSION['user_role'];
$peutEvenementSpecial = false;

if ($roleConnecte === 'admin') {
    $peutEvenementSpecial = true;
} elseif ($roleConnecte === 'partenaire') {
    $enseigne = $modelEnseigne->selectenseigne($_SESSION['user_id']);
    if ($enseigne && $enseigne['statut_compte'] === 'accepte') {
        $peutEvenementSpecial = true;
    }
}
?>
<div class="max-w-container mx-auto px-8 py-12">

    <div class="mb-10">
        <h1 class="font-condensed font-bold uppercase text-ink leading-none mb-3 text-6xl">
            CRÉER UN TOURNOI
        </h1>
        <p class="text-muted text-base">
            Recherche un jeu puis configure ton tournoi. Coût de création : 25 crédits (remboursés si tu supprimes le tournoi).
        </p>
    </div>

    <?php if (!empty($_SESSION['erreur_tournoi'])) { ?>
    <div class="mb-8 border-2 border-danger bg-pale p-4">
        <span class="font-mono text-xs uppercase tracking-widest text-danger font-bold"><?= htmlspecialchars($_SESSION['erreur_tournoi']) ?></span>
    </div>
    <?php unset($_SESSION['erreur_tournoi']); ?>
    <?php } ?>

    <form action="controller/tournois/tournoiController.php" method="POST" class="space-y-10">
        <input type="hidden" name="action" value="creer">
        <input type="hidden" name="jeu_nom" id="jeu-nom" value="">
        <input type="hidden" name="jeu_categorie" id="jeu-categorie" value="">
        <input type="hidden" name="jeu_plateforme" id="jeu-plateforme" value="">
        <input type="hidden" name="jeu_version" id="jeu-version" value="">
        <input type="hidden" name="jeu_img_poster" id="jeu-img-poster" value="">
        <input type="hidden" name="jeu_img_banniere" id="jeu-img-banniere" value="">

        <div>
            <?php $num = '01'; $titre = 'CHOISIR LE JEU'; $ref = ''; include('view/commun/titre_section.php'); ?>

            <div class="border-2 border-primary p-6 shadow-hard-blue bg-offwhite space-y-6">
                <div>
                    <label class="font-mono text-xs text-primary uppercase tracking-widest block mb-1">RECHERCHER UN JEU</label>
                    <div class="flex gap-3">
                        <input type="text" id="champ-recherche-jeu" placeholder="Ex : Street Fighter, Tekken, Valorant, Rocket League..."
                            class="flex-1 border-2 border-ink px-4 py-3 font-sans text-sm text-ink bg-offwhite focus:border-primary focus:outline-none">
                        <button type="button" id="btn-rechercher-jeu" class="font-condensed font-bold text-sm uppercase tracking-wide bg-primary text-white px-6 py-3 shadow-hard-ink hover:bg-primary-light">
                            RECHERCHER
                        </button>
                    </div>
                </div>

                <div id="etat-recherche" class="hidden font-mono text-xs uppercase tracking-widest text-muted"></div>
                <div id="resultats-jeux" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4"></div>

                <div id="bloc-jeu-selectionne" class="hidden border-2 border-success bg-pale p-4 flex items-center gap-4">
                    <div id="apercu-image-jeu" class="w-20 h-14 flex-shrink-0 border border-primary overflow-hidden"></div>
                    <div>
                        <div class="font-mono text-xs text-success uppercase tracking-widest">JEU SÉLECTIONNÉ</div>
                        <div id="apercu-nom-jeu" class="font-condensed font-bold text-2xl uppercase text-ink"></div>
                        <div id="apercu-infos-jeu" class="font-mono text-xs text-muted"></div>
                    </div>
                </div>
            </div>
        </div>

        <div>
            <?php $num = '02'; $titre = 'INFORMATIONS DU TOURNOI'; $ref = ''; include('view/commun/titre_section.php'); ?>

            <div class="border-2 border-primary p-6 shadow-hard-blue bg-offwhite space-y-5">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="font-mono text-xs text-primary uppercase tracking-widest block mb-1">NOM DU TOURNOI</label>
                        <input type="text" name="nom" placeholder="Ex : Tournoi d'hiver"
                            class="w-full border-2 border-ink px-4 py-3 font-sans text-sm text-ink bg-offwhite focus:border-primary focus:outline-none">
                    </div>
                    <div>
                        <label class="font-mono text-xs text-primary uppercase tracking-widest block mb-1">FORMAT DU TOURNOI</label>
                        <select name="type_tournoi" class="w-full border-2 border-ink px-4 py-3 font-sans text-sm text-ink bg-offwhite focus:border-primary focus:outline-none">
                            <option value="Élimination directe">Élimination directe</option>
                            <option value="Phase de poules">Phase de poules</option>
                            <option value="Championnat">Championnat</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="font-mono text-xs text-primary uppercase tracking-widest block mb-1">DESCRIPTION (OPTIONNELLE)</label>
                    <textarea name="description" rows="3" placeholder="Règles, déroulement, informations utiles..."
                        class="w-full border-2 border-ink px-4 py-3 font-sans text-sm text-ink bg-offwhite focus:border-primary focus:outline-none"></textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <?php
                    $dateMin = date('Y-m-d\TH:i');
                    $debutParDefaut = date('Y-m-d\T00:00', strtotime('+1 day'));
                    $finParDefaut = date('Y-m-d\T23:59', strtotime('+1 day'));
                    ?>
                    <div>
                        <label class="font-mono text-xs text-primary uppercase tracking-widest block mb-1">DATE DE DÉBUT</label>
                        <input type="datetime-local" name="date_debut" id="date-debut" value="<?= $debutParDefaut ?>" min="<?= $dateMin ?>" max="2100-12-31T23:59"
                            class="w-full border-2 border-ink px-4 py-3 font-sans text-sm text-ink bg-offwhite focus:border-primary focus:outline-none">
                    </div>
                    <div>
                        <label class="font-mono text-xs text-primary uppercase tracking-widest block mb-1">DATE DE FIN</label>
                        <input type="datetime-local" name="date_fin" id="date-fin" value="<?= $finParDefaut ?>" min="<?= $dateMin ?>" max="2100-12-31T23:59"
                            class="w-full border-2 border-ink px-4 py-3 font-sans text-sm text-ink bg-offwhite focus:border-primary focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    <div>
                        <label class="font-mono text-xs text-primary uppercase tracking-widest block mb-1">NOMBRE DE PLACES</label>
                        <input type="number" name="nb_place" min="2" value="16"
                            class="w-full border-2 border-ink px-4 py-3 font-sans text-sm text-ink bg-offwhite focus:border-primary focus:outline-none">
                    </div>
                    <div>
                        <label class="font-mono text-xs text-primary uppercase tracking-widest block mb-1">
                            PRIX D'ACCÈS (CRÉDITS)<?= !$peutEvenementSpecial ? ' - MAX 200' : '' ?>
                        </label>
                        <input type="number" name="prix_acces" min="0" <?= !$peutEvenementSpecial ? 'max="200"' : '' ?> value="0"
                            class="w-full border-2 border-ink px-4 py-3 font-sans text-sm text-ink bg-offwhite focus:border-primary focus:outline-none">
                    </div>
                    <?php if ($peutEvenementSpecial) { ?>
                    <div>
                        <label class="font-mono text-xs text-primary uppercase tracking-widest block mb-1">CASHPRIZE (CRÉDITS)</label>
                        <input type="number" name="cash_prize" min="0" value="0"
                            class="w-full border-2 border-ink px-4 py-3 font-sans text-sm text-ink bg-offwhite focus:border-primary focus:outline-none">
                    </div>
                    <?php } else { ?>
                    <input type="hidden" name="cash_prize" value="0">
                    <?php } ?>
                </div>

                <button type="submit" class="w-full font-condensed font-bold text-base uppercase tracking-wide bg-accent text-ink py-4 shadow-hard-yellow hover:bg-accent-light">
                    CRÉER LE TOURNOI →
                </button>
            </div>
        </div>
    </form>
</div>

<script>
var couleursProjet = ['bg-primary', 'bg-accent', 'bg-ink', 'bg-success', 'bg-danger', 'bg-warn'];
var champRecherche = document.getElementById('champ-recherche-jeu');
var btnRechercher = document.getElementById('btn-rechercher-jeu');
var zoneResultats = document.getElementById('resultats-jeux');
var zoneEtat = document.getElementById('etat-recherche');
var blocSelectionne = document.getElementById('bloc-jeu-selectionne');

function couleurAleatoire() {
    var index = Math.floor(Math.random() * couleursProjet.length);
    return couleursProjet[index];
}

function selectionnerJeu(jeu) {
    document.getElementById('jeu-nom').value = jeu.nom;
    document.getElementById('jeu-categorie').value = jeu.categorie;
    document.getElementById('jeu-plateforme').value = jeu.plateforme;
    document.getElementById('jeu-version').value = jeu.version;
    document.getElementById('jeu-img-poster').value = jeu.img_poster;
    document.getElementById('jeu-img-banniere').value = jeu.img_banniere;

    var apercuImage = document.getElementById('apercu-image-jeu');
    apercuImage.innerHTML = '';
    if (jeu.img_banniere) {
        var img = document.createElement('img');
        img.src = jeu.img_banniere;
        img.alt = jeu.nom;
        img.className = 'w-full h-full object-cover object-top';
        apercuImage.appendChild(img);
    } else {
        apercuImage.className = 'w-20 h-14 flex-shrink-0 border border-primary ' + couleurAleatoire();
    }

    document.getElementById('apercu-nom-jeu').textContent = jeu.nom;
    document.getElementById('apercu-infos-jeu').textContent = jeu.categorie + (jeu.plateforme ? ' / ' + jeu.plateforme : '');
    blocSelectionne.classList.remove('hidden');
}

function lancerRecherche() {
    var terme = champRecherche.value.trim();
    if (terme.length < 2) {
        zoneEtat.textContent = 'Saisis au moins 2 caractères.';
        zoneEtat.classList.remove('hidden');
        return;
    }

    zoneEtat.textContent = 'Recherche en cours...';
    zoneEtat.classList.remove('hidden');
    zoneResultats.innerHTML = '';

    fetch('controller/tournois/rechercherJeu.php?q=' + encodeURIComponent(terme))
        .then(function (res) { return res.json(); })
        .then(function (jeux) {
            zoneEtat.classList.add('hidden');
            if (!jeux.length) {
                zoneEtat.textContent = 'Aucun jeu trouvé.';
                zoneEtat.classList.remove('hidden');
                return;
            }

            jeux.forEach(function (jeu) {
                var carte = document.createElement('div');
                carte.className = 'border border-primary bg-pale flex flex-col justify-between';

                var visuel = document.createElement('div');
                visuel.className = 'h-28 overflow-hidden border-b border-primary';
                if (jeu.img_banniere) {
                    var img = document.createElement('img');
                    img.src = jeu.img_banniere;
                    img.alt = jeu.nom;
                    img.className = 'w-full h-full object-cover object-top';
                    visuel.appendChild(img);
                } else {
                    visuel.className = 'h-28 border-b border-primary ' + couleurAleatoire();
                }

                var corps = document.createElement('div');
                corps.className = 'p-3 space-y-2';

                var titre = document.createElement('div');
                titre.className = 'font-condensed font-bold text-xl uppercase text-ink leading-tight';
                titre.textContent = jeu.nom;

                var details = document.createElement('div');
                details.className = 'font-mono text-xs text-muted';
                details.textContent = jeu.categorie || 'Jeu vidéo';

                var btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'w-full font-condensed font-bold text-xs uppercase py-2 bg-primary text-white hover:bg-primary-light';
                btn.textContent = 'CHOISIR CE JEU';
                btn.addEventListener('click', function () {
                    selectionnerJeu(jeu);
                });

                corps.appendChild(titre);
                corps.appendChild(details);
                corps.appendChild(btn);

                carte.appendChild(visuel);
                carte.appendChild(corps);
                zoneResultats.appendChild(carte);
            });
        })
        .catch(function () {
            zoneEtat.textContent = 'Erreur lors de la recherche.';
            zoneEtat.classList.remove('hidden');
        });
}

btnRechercher.addEventListener('click', lancerRecherche);

champRecherche.addEventListener('keydown', function (e) {
    if (e.key === 'Enter') {
        e.preventDefault();
        lancerRecherche();
    }
});

var champDateDebut = document.getElementById('date-debut');
var champDateFin = document.getElementById('date-fin');

champDateDebut.addEventListener('change', function () {
    if (champDateDebut.value) {
        champDateFin.min = champDateDebut.value;
    }
});
</script>
