<footer class="site-footer">
    <div class="brand">
        <h2>Rydr.</h2>
        <p>Stap in. Rij weg. Simpel.</p>
    </div>
    <nav class="footer-links" aria-label="Footer">
        <div class="links">
            <h3>Bedrijf</h3>
            <ul>
                <li><a href="/over-ons">Het team</a></li>
                <li><a href="/over-ons#missie">Onze visie</a></li>
                <li><a href="/over-ons-vacatures">Vacatures</a></li>
            </ul>
        </div>
        <div class="links">
            <h3>Service</h3>
            <ul>
                <li><a href="/ons-aanbod">Ons aanbod</a></li>
                <li><a href="/over-ons#contact">Contact</a></li>
                <li><a href="/login-form">Inloggen</a></li>
                <li><a href="/register-form">Account aanmaken</a></li>
            </ul>
        </div>
        <div class="links">
            <h3>Contact</h3>
            <ul>
                <li><a href="mailto:info@rydr.nl">info@rydr.nl</a></li>
                <li><a href="tel:+31881234567">088 123 45 67</a></li>
                <li><a href="/over-ons#contact">Rijekastraat 123</a></li>
            </ul>
        </div>
    </nav>
</footer>
<div class="legal-footer">
    <div class="legal">
        <div class="copyright">
            © <?= date("Y") ?> Rydr. Alle rechten voorbehouden.
        </div>
    </div>
    <nav class="legal-links" aria-label="Juridische links">
        <ul>
            <li><a href="/over-ons#contact">Privacy</a></li>
            <li><a href="/over-ons#contact">Voorwaarden</a></li>
        </ul>
    </nav>
</div>
<div id="loginModal" class="modal hidden">
    <div class="modal-content" role="dialog" aria-modal="true" aria-labelledby="loginModalTitle">
        <h2 id="loginModalTitle">Welkom bij Rydr</h2>
        <p>Kies hoe je verder wilt gaan:</p>
        <div class="modal-actions">
            <a href="/login-form" class="button-secondary">Inloggen</a>
            <a href="/register-form" class="button-primary">Account aanmaken</a>
        </div>
        <button class="modal-close" type="button" aria-label="Sluit venster">&times;</button>
    </div>
</div>
<script src="assets/javascript/main.js" defer></script>

</body>
</html>
