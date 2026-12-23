</main>
<footer class="site-footer">
    <div class="container footer-main">
        <div class="footer-brand-column">
            <a class="brand brand-footer" href="index.php">
                <span class="brand-mark" aria-hidden="true">S</span>
                <span class="brand-name">SPORTIFY<span class="brand-dot">.</span></span>
            </a>
            <p>Le bon équipement pour aller plus loin. Choisissez votre prochain objectif, on s’occupe du reste.</p>
        </div>
        <div class="footer-column">
            <h2>Explorer</h2>
            <a href="catalogue.php">Tout le catalogue</a>
            <a href="catalogue.php?categorie=running">Course à pied</a>
            <a href="catalogue.php?categorie=football">Football</a>
            <a href="apropos.php">Notre histoire</a>
        </div>
        <div class="footer-column">
            <h2>Besoin d’aide ?</h2>
            <a href="contact.php">Nous contacter</a>
            <span><?= e(TELEPHONE_BOUTIQUE) ?></span>
            <span><?= e(EMAIL_BOUTIQUE) ?></span>
            <span>Casablanca, Maroc</span>
        </div>
        <div class="footer-note">
            <span class="eyebrow">BOUGEZ À VOTRE RYTHME</span>
            <p>Une pièce en plus, un record en moins.</p>
            <a class="text-link text-link-light" href="catalogue.php">Découvrir la collection <span aria-hidden="true">↗</span></a>
        </div>
    </div>
    <div class="container footer-bottom">
        <span>&copy; <?= date('Y') ?> SPORTIFY. Tous droits réservés.</span>
        <span>Fait pour le mouvement.</span>
    </div>
</footer>
</body>
</html>
