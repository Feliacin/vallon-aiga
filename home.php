<?php 
    $pageTitle = "Accueil";
    $metaDesc = "Le Vallon d'Aïga, lieu insolite au cœur de l'Ariège, hébergement, restauration, accueil de groupes.";
    $loadSwiper = true;
    $loadAOS = true;
    include 'includes/header.php';
?>

<main>
    <!-- Carrousel présentation -->
    <section>
        <div class="container">
            <div class="swiper presentation-swiper">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <img src="assets/images/caroussel/vallon.avif" alt="Hébergement Vallon d'Aïga">
                    </div>
                    <div class="swiper-slide">
                        <img src="assets/images/caroussel/salon.avif" alt="Restauration locale">
                    </div>
                    <div class="swiper-slide">
                        <img src="assets/images/caroussel/enfants.avif" alt="Bien-être et nature">
                    </div>
                    <div class="swiper-slide">
                        <img src="assets/images/caroussel/paysage.avif" alt="Activités nature">
                    </div>
                    <div class="swiper-slide">
                        <img src="assets/images/caroussel/parquet.avif" alt="Salle de pratique">
                    </div>
                    <div class="swiper-slide">
                        <img src="assets/images/caroussel/ane.avif" alt="Séminaires et événements">
                    </div>
                    <div class="swiper-slide">
                        <img src="assets/images/caroussel/restauration.avif" alt="Séminaires et événements">
                    </div>
                    <div class="swiper-slide">
                        <img src="assets/images/caroussel/vue-aerienne.avif" alt="Séminaires et événements">
                    </div>
                    <div class="swiper-slide">
                        <img src="assets/images/caroussel/mariage.avif" alt="Séminaires et événements">
                    </div>
                </div>
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
            </div>
        </div>
    </section>

    <!-- Section texte de présentation -->
    <section>
        <div class="container">
            <i class="fas fa-mountain deco-icon deco-warm size-md pos-top-left"></i>

            <div class="text-block" data-aos="fade-up">
                <h2 class="soft-title">Un gîte en nature</h2>
                <p>Au cœur des Pyrénées ariégeoises, le <strong>Vallon d'Aïga</strong> présente un cadre exceptionnel inondé de nature et de tranquillité. Classé Natura 2000 faune et flore, l'endroit a su garder ses attraits sauvages tout en s'embellissant par le soin des habitants.</p>
                <p>Le Vallon d'Aïga, c'est le lieu idéal pour sillonner l'Ariège à la recherche de ses trésors, mais c'est aussi le plaisir d'oublier sa voiture, de se reposer et prendre le bon air en parcourant les multiples sentiers de randonnées qui entourent le domaine.</p>
                <p>Se ressourcer en famille ou entre amis ? Une réception pour un événement ? Un séminaire, un stage à organiser ? Notre équipe s'adapte à vos envies.</p>
            </div>

            <!-- Nos services -->
            <div class="cards-grid layout-services">
                <a href="services" class="service-card" data-aos="fade-up" data-aos-delay="0">
                    <div class="service-icon">
                        <i class="fas fa-bed"></i>
                    </div>
                    <h3>Hébergement</h3>
                    <p>Chambres et dortoirs</p>
                </a>
                <a href="services" class="service-card" data-aos="fade-up" data-aos-delay="150">
                    <div class="service-icon">
                        <i class="fas fa-utensils"></i>
                    </div>
                    <h3>Restauration</h3>
                    <p>Cuisine bio et locale</p>
                </a>
                <a href="services" class="service-card" data-aos="fade-up" data-aos-delay="300">
                    <div class="service-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3>Espaces de réunion</h3>
                    <p>Salles de vie et de pratique</p>
                </a>
            </div>
            <i class="fas fa-leaf deco-icon deco-green size-lg pos-bottom-right"></i>
            <div class="text-block" data-aos="fade-up">
                <h2 class="soft-title">Plus qu'un gîte, un tiers-lieu</h2>
                <p>Le Vallon d'Aïga est aussi un lieu de vie et de projets partagés. Nous accueillons des résidents permanents et des entrepreneurs engagés qui contribuent à faire vivre ce lieu unique.</p>
                <p>L'association <strong>Kpsens</strong> y a établi son bureau et organise des événements culturels ainsi que des animations pédagogiques, sur site et en dehors.</p>
                <p>Parmi nos résidents : <strong>Les légumes de Gaïa</strong>, le projet de Lucie Lerry, jeune maraîchère installée sur 1 hectare labellisé Nature et Progrès, certifié agriculture biologique en vente directe. Et <strong>Avenir Paysages</strong>, l'entreprise de Jérémy Goisque, paysagiste à la fibre permacole qui intervient ici et ailleurs pour créer des espaces vivants et durables.</p>
            </div>
        
        </div>
    </section>
    <div class="back-to-roots-container">
        <a href="index.html" class="whimsical-portal-link">
            <i class="fas fa-leaf portal-icon left-icon"></i>
            
            <span class="portal-text">Kpsens &amp; le Vallon d'Aïga</span>
            
            <i class="fas fa-leaf portal-icon right-icon"></i>
        </a>
    </div>
</main>

<?php include 'includes/footer.php'; ?>