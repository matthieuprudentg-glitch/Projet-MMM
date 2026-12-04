<div class="max-w-container mx-auto px-8 py-12">

    <div class="mb-10">
        <h1 class="font-condensed font-bold uppercase text-ink leading-none mb-3 text-6xl">
            CONNEXION ET INSCRIPTION
        </h1>
        <p class="text-muted text-base">
            Connecte-toi ou crée ton compte pour créer et rejoindre des tournois.
        </p>
    </div>

    <?php if (!empty($_SESSION['succes_connexion'])) { ?>
    <div class="mb-6 border-2 border-success bg-pale p-4 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <span class="w-3 h-3 bg-success inline-block"></span>
            <span class="font-mono text-xs uppercase tracking-widest text-ink font-bold"><?= htmlspecialchars($_SESSION['succes_connexion']) ?></span>
        </div>
    </div>
    <?php unset($_SESSION['succes_connexion']); ?>
    <?php } ?>

    <?php if (!empty($_SESSION['erreur_connexion'])) { ?>
    <div class="mb-6 border-2 border-danger bg-pale p-4 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <span class="w-3 h-3 bg-danger inline-block"></span>
            <span class="font-mono text-xs uppercase tracking-widest text-danger font-bold"><?= htmlspecialchars($_SESSION['erreur_connexion']) ?></span>
        </div>
    </div>
    <?php unset($_SESSION['erreur_connexion']); ?>
    <?php } ?>

    <div class="grid grid-cols-1 md:grid-cols-2 border-2 border-primary shadow-hard-blue">

        <div class="p-8 border-b-2 md:border-b-0 md:border-r-2 border-primary">
            <div class="font-mono text-xs text-primary uppercase tracking-widest mb-6 pb-3 border-b border-primary">
                FORMULAIRE : CONNEXION
            </div>
            <form action="controller/auth/authController.php" method="POST" class="space-y-5">
                <input type="hidden" name="action" value="connecter">
                <div>
                    <label class="font-mono text-xs text-primary uppercase tracking-widest block mb-1">ADRESSE EMAIL</label>
                    <input type="email" name="email" placeholder="nom@exemple.fr"
                        class="w-full border-2 border-ink px-4 py-3 font-sans text-sm text-ink bg-offwhite focus:border-primary focus:outline-none">
                </div>
                <div>
                    <label class="font-mono text-xs text-primary uppercase tracking-widest block mb-1">MOT DE PASSE</label>
                    <input type="password" name="mdp" placeholder="••••••••"
                        class="w-full border-2 border-ink px-4 py-3 font-sans text-sm text-ink bg-offwhite focus:border-primary focus:outline-none">
                </div>
                <button type="submit" class="w-full font-condensed font-bold text-sm uppercase tracking-wide bg-primary text-white py-3 shadow-hard-ink hover:bg-primary-light mt-2">
                    SE CONNECTER →
                </button>
            </form>
        </div>

        <div class="p-8">
            <div class="font-mono text-xs text-primary uppercase tracking-widest mb-6 pb-3 border-b border-primary">
                FORMULAIRE : INSCRIPTION
            </div>

            <div class="grid grid-cols-2 gap-3 mb-6">
                <button type="button" id="btn-joueur" class="font-condensed font-bold text-sm uppercase tracking-wide py-3 border-2 border-primary bg-primary text-white shadow-hard-ink">
                    JOUEUR
                </button>
                <button type="button" id="btn-partenaire" class="font-condensed font-bold text-sm uppercase tracking-wide py-3 border-2 border-primary bg-offwhite text-ink hover:bg-pale">
                    PARTENAIRE
                </button>
            </div>

            <form action="controller/auth/authController.php" method="POST" enctype="multipart/form-data" class="space-y-5">
                <input type="hidden" name="action" value="inscrire">
                <input type="hidden" name="type_compte" id="type-compte" value="joueur">

                <div id="champs-joueur" class="space-y-5">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="font-mono text-xs text-primary uppercase tracking-widest block mb-1">NOM</label>
                            <input type="text" name="nom" placeholder="Ton nom"
                                class="w-full border-2 border-ink px-4 py-3 font-sans text-sm text-ink bg-offwhite focus:border-primary focus:outline-none">
                        </div>
                        <div>
                            <label class="font-mono text-xs text-primary uppercase tracking-widest block mb-1">PRÉNOM</label>
                            <input type="text" name="prenom" placeholder="Ton prénom"
                                class="w-full border-2 border-ink px-4 py-3 font-sans text-sm text-ink bg-offwhite focus:border-primary focus:outline-none">
                        </div>
                    </div>
                    <div>
                        <label class="font-mono text-xs text-primary uppercase tracking-widest block mb-1">PSEUDO</label>
                        <input type="text" name="pseudo" placeholder="Ton pseudo"
                            class="w-full border-2 border-ink px-4 py-3 font-sans text-sm text-ink bg-offwhite focus:border-primary focus:outline-none">
                    </div>
                    <div>
                        <label class="font-mono text-xs text-primary uppercase tracking-widest block mb-1">STATUT JOUEUR</label>
                        <select name="professionnel"
                            class="w-full border-2 border-ink px-4 py-3 font-sans text-sm text-ink bg-offwhite focus:border-primary focus:outline-none">
                            <option value="amateur">Amateur</option>
                            <option value="professionnel">Professionnel</option>
                        </select>
                    </div>
                </div>

                <div id="champs-partenaire" class="hidden space-y-5">
                    <div>
                        <label class="font-mono text-xs text-primary uppercase tracking-widest block mb-1">NOM DE L'ENSEIGNE</label>
                        <input type="text" name="nom_enseigne" placeholder="Nom de votre entreprise ou sponsor"
                            class="w-full border-2 border-ink px-4 py-3 font-sans text-sm text-ink bg-offwhite focus:border-primary focus:outline-none">
                    </div>
                    <div>
                        <label class="font-mono text-xs text-primary uppercase tracking-widest block mb-1">CATÉGORIE</label>
                        <select name="categorie"
                            class="w-full border-2 border-ink px-4 py-3 font-sans text-sm text-ink bg-offwhite focus:border-primary focus:outline-none">
                            <option value="sponsor">Sponsor</option>
                            <option value="editeur">Éditeur</option>
                            <option value="plateforme">Plateforme</option>
                            <option value="media">Média</option>
                            <option value="evenement">Événement</option>
                        </select>
                    </div>
                    <div>
                        <label class="font-mono text-xs text-primary uppercase tracking-widest block mb-1">LOGO (OPTIONNEL)</label>
                        <input type="file" name="logo" accept="image/*"
                            class="w-full border-2 border-ink px-4 py-2 font-sans text-sm text-ink bg-offwhite focus:border-primary focus:outline-none">
                    </div>
                    <div>
                        <label class="font-mono text-xs text-primary uppercase tracking-widest block mb-1">DESCRIPTION (OPTIONNELLE)</label>
                        <textarea name="description" rows="3" placeholder="Présentation de votre enseigne"
                            class="w-full border-2 border-ink px-4 py-3 font-sans text-sm text-ink bg-offwhite focus:border-primary focus:outline-none"></textarea>
                    </div>
                </div>

                <div>
                    <label class="font-mono text-xs text-primary uppercase tracking-widest block mb-1">ADRESSE EMAIL</label>
                    <input type="email" name="email" placeholder="nom@exemple.fr"
                        class="w-full border-2 border-ink px-4 py-3 font-sans text-sm text-ink bg-offwhite focus:border-primary focus:outline-none">
                </div>
                <div>
                    <label class="font-mono text-xs text-primary uppercase tracking-widest block mb-1">MOT DE PASSE</label>
                    <input type="password" name="mdp" placeholder="••••••••"
                        class="w-full border-2 border-ink px-4 py-3 font-sans text-sm text-ink bg-offwhite focus:border-primary focus:outline-none">
                </div>
                <div>
                    <label class="font-mono text-xs text-primary uppercase tracking-widest block mb-1">CONFIRMER LE MOT DE PASSE</label>
                    <input type="password" name="mdp_confirm" placeholder="••••••••"
                        class="w-full border-2 border-ink px-4 py-3 font-sans text-sm text-ink bg-offwhite focus:border-primary focus:outline-none">
                </div>
                <label class="flex items-center gap-3 cursor-pointer p-3 bg-accent">
                    <input type="checkbox" name="cgu" value="1" class="w-4 h-4 border-2 border-ink flex-shrink-0">
                    <span class="font-mono text-xs text-ink tracking-widest uppercase">J'accepte les conditions d'utilisation</span>
                </label>
                <button type="submit" class="w-full font-condensed font-bold text-sm uppercase tracking-wide bg-accent text-ink py-3 shadow-hard-yellow hover:bg-accent-light">
                    CRÉER MON COMPTE →
                </button>
            </form>
        </div>

    </div>
</div>

<script>
var btnJoueur = document.getElementById('btn-joueur');
var btnPartenaire = document.getElementById('btn-partenaire');
var champsJoueur = document.getElementById('champs-joueur');
var champsPartenaire = document.getElementById('champs-partenaire');
var inputTypeCompte = document.getElementById('type-compte');

btnJoueur.addEventListener('click', function () {
    inputTypeCompte.value = 'joueur';
    champsJoueur.classList.remove('hidden');
    champsPartenaire.classList.add('hidden');
    btnJoueur.classList.add('bg-primary', 'text-white', 'shadow-hard-ink');
    btnJoueur.classList.remove('bg-offwhite', 'text-ink', 'hover:bg-pale');
    btnPartenaire.classList.remove('bg-primary', 'text-white', 'shadow-hard-ink');
    btnPartenaire.classList.add('bg-offwhite', 'text-ink', 'hover:bg-pale');
});

btnPartenaire.addEventListener('click', function () {
    inputTypeCompte.value = 'partenaire';
    champsPartenaire.classList.remove('hidden');
    champsJoueur.classList.add('hidden');
    btnPartenaire.classList.add('bg-primary', 'text-white', 'shadow-hard-ink');
    btnPartenaire.classList.remove('bg-offwhite', 'text-ink', 'hover:bg-pale');
    btnJoueur.classList.remove('bg-primary', 'text-white', 'shadow-hard-ink');
    btnJoueur.classList.add('bg-offwhite', 'text-ink', 'hover:bg-pale');
});
</script>
