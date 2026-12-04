</main>

<footer class="bg-offwhite border-t-2 border-primary mt-16">
    <div class="max-w-container mx-auto px-8 py-12 text-center">
        <div class="mb-6 flex justify-center">
            <img src="assets/img/logo/logo_agon_transparent.png" alt="AGON" class="h-16 w-auto object-contain">
        </div>
        <div class="font-mono text-xs uppercase tracking-widest text-muted space-x-3">
            <a href="#" class="hover:text-primary">Mentions légales</a>
            <span>·</span>
            <a href="#" class="hover:text-primary">Contact</a>
            <span>·</span>
            <a href="index.php?page=partenaires" class="hover:text-primary">Partenaires</a>
            <span>·</span>
            <span>© 2026 AGON</span>
        </div>
    </div>
</footer>

<script>
// Menu mobile : affiche ou cache la navigation quand on clique sur MENU
var boutonMenu = document.getElementById('menu-toggle');
var menuMobile = document.getElementById('menu-mobile');

if (boutonMenu && menuMobile) {
    boutonMenu.addEventListener('click', function () {
        menuMobile.classList.toggle('hidden');
    });
}
</script>

</body>
</html>
