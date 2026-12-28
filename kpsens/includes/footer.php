<footer>
    <div class="container">
        <!-- Colonne 1 : Contact -->
        <div class="footer-column">
            <div class="social-links">
                <a href="https://www.facebook.com/Kpsens" target="_blank" rel="noopener" aria-label="Facebook"><i class="fab fa-facebook"></i></a>
            </div>

            <div class="contact-item">
                <i class="fas fa-envelope"></i>
                <a href="mailto:contact@kpsens.com">contact@kpsens.com</a>
            </div>

            <div class="contact-item">
                <i class="fas fa-phone"></i>
                <a href="tel:+33532429510">05 32 42 95 10</a>
            </div>

            <div class="contact-item">
                <i class="fas fa-map-marker-alt"></i>
                <a href="https://maps.app.goo.gl/2nZMWepbRaYmRn2d6" target="_blank" rel="noopener">
                    2 chemin du col d'Ussat<br>09400 Ornolac-Ussat-les-Bains
                </a>
            </div>
        </div>

        <!-- Colonne 2 : Newsletter (liste Mailchimp de Kpsens) -->
        <div class="footer-column newsletter-column">
            <p class="footer-text">Recevez les nouvelles et les prochains rendez-vous de l'association.</p>

            <form class="newsletter-form" action="https://kpsens.us11.list-manage.com/subscribe/post?u=e9053c0aa3b584130cc8f11f2&amp;id=249227efc4" method="post" target="_blank">
                <label for="newsletter-email" class="visually-hidden">Votre adresse e-mail</label>
                <input type="email" id="newsletter-email" name="EMAIL" placeholder="Votre adresse e-mail" required>
                <!-- Champ piège anti-robots demandé par Mailchimp : ne pas supprimer -->
                <div class="visually-hidden" aria-hidden="true">
                    <input type="text" name="b_e9053c0aa3b584130cc8f11f2_249227efc4" tabindex="-1" value="">
                </div>
                <button type="submit" aria-label="S'inscrire à la newsletter"><i class="fas fa-paper-plane"></i></button>
            </form>
        </div>

        <!-- Colonne 3 : Adhésion -->
        <div class="footer-column cta-column">
            <p class="cta-text">L'association ne pourrait pas vivre sans vous&nbsp;!</p>
            <a class="footer-btn" href="https://www.helloasso.com/associations/kpsens/adhesions/bulletin-d-adhesion-association-kpsens" target="_blank" rel="noopener">
                <i class="fas fa-heart"></i> Adhérer à l'association
            </a>
        </div>
    </div>

    <div class="legal-signature">
        <span class="copyright">&copy; <?= date('Y') ?> Association Kpsens</span>
        <span class="separator">&bull;</span>
        <a href="mentions">Mentions légales</a>
    </div>
</footer>

<script src="js/dessins.js"></script>

<?php if (!empty($loadAOS)): ?>
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script src="js/aos.js"></script>
<?php endif; ?>

</body>
</html>
