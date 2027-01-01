<?php
    $pageTitle = "Accueil - Kpsens";
    $metaDesc = "L'association Kpsens s'inscrit dans une dynamique de transition économique, écologique et sociale, au Vallon d'Aïga, en Ariège.";
    $loadAOS = true; // animations d'apparition au défilement, comme sur le Vallon
    require_once 'includes/blog.php'; // pour afficher les derniers articles
    require_once 'includes/croquis.php';
    include 'includes/header.php';
?>

<main>
    <!-- Ouverture : l'arc « Cheminons ensemble » puis le mot de bienvenue -->
    <section>
        <div class="container">
            <div class="dessin" role="img" aria-label="Cheminons ensemble ! Observateurs du passé, acteurs du présent, choisissons notre avenir. Contribuer, accompagner, promouvoir.">
                <!-- Temps 1 : l'arc et le logo -->
                <img class="temps-1" src="assets/images/slides/slide-3-1.avif" alt="">
                <!-- Temps 2 : les rayons et les textes courbes -->
                <img class="temps-2" src="assets/images/slides/slide-3-4.avif" alt="">
                <img class="temps-2" src="assets/images/slides/slide-3-3.avif" alt="">
                <img class="temps-2" src="assets/images/slides/slide-3-2.avif" alt="">
                <!-- Temps 3 : les trois missions et leurs flèches -->
                <img class="temps-3" src="assets/images/slides/slide-3-5.avif" alt="">
                <img class="temps-3" src="assets/images/slides/slide-3-6.avif" alt="">
            </div>

            <div class="text-block intro-fade-in apres-dessin">
                <h1>Bienvenue sur Kpsens</h1>
                <p>L'association <strong>Kpsens</strong> s'inscrit dans une dynamique de transition économique, écologique et sociale, nécessaire au développement de modes de vie respectueux de l'Homme et de l'environnement.</p>
                <p>L'ensemble de ses actions est mu par la valorisation des formes d'intelligence collective et la diffusion d'une information fertile grâce à l'échange et au partage des expériences.</p>
            </div>
        </div>
    </section>

    <!-- Au Vallon d'Aïga : l'épanouissement de l'être humain au cœur des organisations -->
    <section>
        <?= croquis('soleil', 'croquis-terre taille-md pos-top-left') ?>
        <div class="container">
            <div class="dessin" role="img" aria-label="L'épanouissement de l'être humain au cœur des organisations : connaissance de soi, travail coopératif, facilitation, intelligence collective, connaissance des autres, expérimentation, synergie de groupes. Oser créer pour agir autrement.">
                <!-- Temps 1 : les personnages et la flèche -->
                <img class="temps-1" src="assets/images/slides/slide-2-2.avif" alt="">
                <img class="temps-1" src="assets/images/slides/slide-2-1.avif" alt="">
                <!-- Temps 2 : les bulles -->
                <img class="temps-2" src="assets/images/slides/slide-2-5.avif" alt="">
                <!-- Temps 3 : le feutre, la planète et « Oser créer » -->
                <img class="temps-3" src="assets/images/slides/slide-2-3.avif" alt="">
                <img class="temps-3" src="assets/images/slides/slide-2-4.avif" alt="">
                <img class="temps-3" src="assets/images/slides/slide-2-6.avif" alt="">
            </div>

            <div class="text-block" data-aos="fade-up">
                <h2>L'épanouissement de l'être humain</h2>
                <p>Nous vous accueillons dans un cadre serein à notre centre, <a class="simple-link" href="https://www.vallon-aiga.com/accueil">le Vallon d'Aïga</a>, situé à Ornolac-Ussat-les-Bains en Ariège. Ce lieu, se trouvant au milieu de la nature, permet de s'y reposer, de s'y ressourcer, mais aussi de s'y retrouver.</p>
                <p>Parce que l'apprentissage de la connaissance de soi est un enjeu majeur dans l'émergence d'un vivre ensemble harmonieux, Kpsens est guidée par une véritable volonté de replacer l'épanouissement de l'être humain au cœur des organisations et de leurs projets.</p>
            </div>
        </div>
    </section>

    <!-- Semons les idées de demain : pensée globale, action locale -->
    <section>
        <?= croquis('fleur', 'croquis-eau taille-md pos-bottom-left') ?>
        <div class="container">
            <div class="dessin" role="img" aria-label="Pensée globale, action locale : le collectif, l'homme, la nature. Cap vers plus de sens.">
                <!-- L'ordre des images fixe la superposition ; les classes fixent l'ordre d'apparition -->
                <!-- Temps 2 : la tête et la main avec leurs flèches -->
                <img class="temps-2" src="assets/images/slides/slide-1-4.avif" alt="">
                <img class="temps-2" src="assets/images/slides/slide-1-3.avif" alt="">
                <!-- Temps 1 : les engrenages, le logo et le ruban -->
                <img class="temps-1" src="assets/images/slides/slide-1-2.avif" alt="">
                <!-- Temps 3 : le collectif, l'homme, la nature -->
                <img class="temps-3" src="assets/images/slides/slide-1-5.avif" alt="">
                <img class="temps-1" src="assets/images/slides/slide-1-1.avif" alt="">
            </div>

            <div class="text-block" data-aos="fade-up">
                <h2>Semons les idées de demain</h2>
                <p>Expérimenter localement de nouveaux projets, c'est créer l'émergence d'un mouvement de citoyenneté nouveau.</p>
            </div>
        </div>
    </section>

    <!-- Les trois derniers articles du blog (pris automatiquement dans data/posts.json) -->
    <section id="nouvelles">
        <?= croquis('branche', 'croquis-eau taille-lg pos-bottom-right') ?>
        <div class="container">
            <div class="text-block" data-aos="fade-up">
                <h2 class="soft-title">Dernières nouvelles</h2>
            </div>

            <div class="cards-grid layout-blog">
                <?php foreach (array_slice(load_posts(), 0, 3) as $i => $post) { render_post_card($post, $i * 150); } ?>
            </div>

            <div class="back-link" data-aos="fade-up">
                <a href="blog" class="btn-ghost"><i class="fas fa-arrow-right"></i>&nbsp; Tous les articles</a>
            </div>
        </div>
    </section>

    <!-- Lien vers le portail commun au Vallon d'Aïga et à Kpsens -->
    <div class="back-to-roots-container" data-aos="fade-up" data-aos-delay="400">
        <a href="../index.html" class="whimsical-portal-link">
            <i class="fas fa-leaf portal-icon left-icon"></i>
            <span class="portal-text">Kpsens &amp; le Vallon d'Aïga</span>
            <i class="fas fa-leaf portal-icon right-icon"></i>
        </a>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
