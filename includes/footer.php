<footer>
    <div class="container">
        <!-- Colonne 1 : Contact -->
        <div class="footer-column">
            <div class="social-links">
                <a href="https://www.facebook.com/CentreVallonai/" aria-label="Facebook"><i class="fab fa-facebook"></i></a>
                <a href="https://www.instagram.com/vallon_aiga/" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
            </div>
            
            <div class="contact-item">
                <i class="fas fa-envelope"></i>
                <a href="mailto:contact@vallon-aiga.com">contact@vallon-aiga.com</a>
            </div>
            
            <div class="contact-item">
                <i class="fas fa-phone"></i>
                <a href="tel:+33053242951">(+33) 05 32 42 95 10</a>
            </div>
            
            <div class="contact-item">
                <i class="fas fa-map-marker-alt"></i>
                <a href="https://maps.app.goo.gl/2nZMWepbRaYmRn2d6" target="_blank">
                    2 chemin du col d'Ussat<br>09400 Ornolac-Ussat-les-Bains
                </a>
            </div>
            
            <p class="hours">
                Horaires secrétariat :<br>
                <span class="hours-day">Mardi</span> 9h-13h<br>
                <span class="hours-day">Mercredi</span> 9h-17h<br>
                <span class="hours-day">Jeudi</span> 9h-13h<br>
                <span class="hours-day">Vendredi</span> 9h-13h
            </p>
        </div>
        
        <!-- Colonne 2 : Accès -->
        <div class="footer-column">
            <div class="access-section">
                <div class="access-icons">
                    <div class="access-icon">
                        <i class="fas fa-car"></i>
                    </div>
                    <div class="access-icon">
                        <i class="fas fa-train"></i>
                    </div>
                </div>
                <h3 class="access-title">Accès routier</h3>
                <ul class="access-list">
                    <li>Route d'Andorre</li>
                    <li>1h15 de Toulouse</li>
                    <li>30 mn de Foix</li>
                    <li>20mn d'Ax-les-Thermes</li>
                    <li>5mn de Tarascon-sur-Ariège</li>
                </ul>
                <h3 class="access-title">Gare</h3>
                <ul class="access-list">
                    <li>Tarascon-sur-Ariège</li>
                </ul>
            </div>
        </div>
        
        <!-- Colonne 3 : CTA -->
        <div class="footer-column cta-column">
            <p class="cta-text">Faites vivre un projet de transition écologique ancré dans une économie solidaire</p>
            <a class="footer-btn" href="adherer">
                <i class="fas fa-seedling"></i> Devenez sociétaire
            </a>
            <div class="legal-signature">
                <span class="copyright">&copy; 2026 Vallon d'Aïga</span>
                <span class="separator">&bull;</span>
                <a href="mentions">Mentions légales</a>
            </div>
        </div>
    </div>
</footer>

<script src="js/common.js"></script>

<?php if (!empty($loadAOS)): ?>
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script src="js/aos.js"></script>
<?php endif; ?>

<?php if (!empty($loadEvents)): ?>
    <script src="js/events.js"></script>
<?php endif; ?>

<?php if (!empty($loadSwiper)): ?>
    <script src="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            new Swiper('.presentation-swiper', {
                slidesPerView: 1.3,
                centeredSlides: true,
                spaceBetween: 30,
                loop: true,
                autoplay: { delay: 5000, disableOnInteraction: false },
                speed: 900,
                grabCursor: true,
                navigation: {
                    nextEl: '.swiper-button-next',
                    prevEl: '.swiper-button-prev',
                },
                breakpoints: {
                    640:  { slidesPerView: 1.2 },
                    768:  { slidesPerView: 1.4 },
                    1024: { slidesPerView: 1.5 },
                    1280: { slidesPerView: 1.6 }
                    },
                on: {
                    afterInit: function (swiper) {
                        // On force une mise à jour immédiate pour être sûr que tout est calé
                        swiper.update();
                        
                        // On attend la prochaine "frame" d'affichage (environ 16ms)
                        window.requestAnimationFrame(() => {
                            // On ajoute la classe. 
                            // Grâce au CSS ci-dessus, les transitions se réactivent 
                            // SEULEMENT maintenant, une fois que tout est immobile.
                            swiper.el.classList.add('loaded');
                        });
                    }
                }
            });
        });
    </script>
<?php endif; ?>

</body>
</html>