<?php 
    $pageTitle = "Nos services";
    $metaDesc = "Découvrez nos hébergements, notre restauration flexible et nos espaces pour groupes et particuliers en Ariège.";
    $loadSwiper = true;
    $loadAOS = true;
    include 'includes/header.php'; 
?>

<main>
    <section>
        <div class="container">
            <div class="text-block intro-fade-in">
                <h1>Des séjours pour tous</h1>
                <p>De la réservation individuelle à la privatisation du site, d'un passage d'une nuit à un séjour d'un mois, nous accueillons tous les projets. le Vallon d'Aïga module ses espaces et ses services pour s'adapter à votre rythme.</p>
            </div>

            <div class="separator-horizontal"></div>
        </div>
    </section>

    <section class="services-columns">
        <div class="container services-layout" id="columns" data-aos="animate-separator" data-aos-delay="500">
            
            <!-- COLONNE GAUCHE -->
            <div class="services-layout__left">
                <div class="service-block" data-aos="fade-up">
                    <img src="assets/images/public/particuliers.avif" alt="">
                    <div class="text-content">
                        <h3>Séjours Individuels & Familiaux</h3>
                        <p>Pour un mariage, une soirée, des vacances au grand air. Ou simplement pour s'arrêter dans un lieu apaisant.</p>
                    </div>
                </div>

                <div class="service-block" data-aos="fade-up">
                    <div class="text-content">
                        <h3>Stages, Associations & Clubs</h3>
                        <p>De grandes salles et de beaux extérieurs pour pratiquer ensemble votre passion.</p>
                    </div>
                    <img src="assets/images/public/stages.avif" alt="">
                </div>

                <!-- et ainsi de suite, en alternant l’ordre img / text-content -->
                <div class="service-block" data-aos="fade-up">
                    <img src="assets/images/public/entreprises.avif" alt="">
                    <div class="text-content">
                        <h3>Entreprises</h3>
                        <p>Vous souhaitez retrouver votre équipe loin de la ville ? Renforcez vos liens et votre créativité lors de votre séjour au vallon d'Aïga.</p>
                    </div>
                </div>

                <div class="service-block" data-aos="fade-up">
                    <div class="text-content">
                        <h3>Ecoles & colos</h3>
                        <p>Un cadre paisible et sécurisé parfait pour les groupes d'enfants. Des ateliers de sensibilisation au développement durable vous sont aussi proposés par Kpsens.</p>
                    </div>
                    <img src="assets/images/public/ecoles.avif" alt="">
                </div>

            </div>
            <!-- COLONNE DROITE (inchangée, juste un peu plus étroite) -->
            <div class="services-layout__right" style="position: relative;" data-aos="fade-up">
                <i class="fas fa-leaf deco-icon deco-warm size-md pos-top-right"></i>
                <h3><i class="fas fa-bed"></i>&ensp;Hébergement</h3>
                <ul class="custom-list">
                    <li><strong>13 chambres </strong> de 2 à 5 personnes</li>
                    <li><strong>2 dortoirs</strong> de 12 lits</li>
                    <li>Jusqu'à <strong>61 personnes</strong> en dur</li>
                    <li>Emplacements pour le <strong>camping</strong></li>
                </ul>
                <h3><i class="fas fa-utensils"></i>&ensp;Restauration</h3>
                <ul class="custom-list">
                    <li><strong>Pension complète ou demi-pension</strong><br>Une cuisine saine et majoritairement bio ou locale (paniers repas possibles).</li>
                    <li><strong>Gestion libre</strong><br>Une cuisine équipée est accessible pour vous permettre de préparer vos repas en toute liberté.</li>
                </ul>
                <h3><i class="fas fa-warehouse"></i>&ensp;Espaces</h3>
                <ul class="custom-list">
                    <li>1 salle parquet de 120m²</li>
                    <li>1 salle de vie de 80m²</li>
                    <li>1 salle de restauration</li>
                    <li>1 chapelle de 80m²</li>
                    <li>Extérieurs vastes et jolis</li>
                </ul>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>