<?php
    $pageTitle = "Les réalisations - Kpsens";
    $metaDesc = "Le Vallon d'Aïga, l'Oïkos, le Transi-Jeunes, les Manifestations vertes : les projets portés par l'association Kpsens.";
    $loadAOS = true; // animations d'apparition au défilement, comme sur le Vallon
    require_once 'includes/croquis.php';
    include 'includes/header.php';
?>

<main>
    <!-- Les sections alternent fond blanc (classe "section-blanche") et fond gris (par défaut) -->
    <section>
        <div class="container">
            <div class="text-block intro-fade-in">
                <h1>Les réalisations</h1>
                <p>Depuis 2013, Kpsens expérimente des projets sur son territoire. Certains n'ont duré qu'un temps ; d'autres ont traversé les années et vivent encore aujourd'hui.</p>
            </div>

            <div class="separator-horizontal"></div>

            <!-- Sommaire : chaque pastille renvoie à sa section plus bas ; elles apparaissent l'une après l'autre -->
            <ul class="sommaire">
                <li data-aos="fade-up" data-aos-delay="300"><a href="#vallon"><span class="sommaire-icone"><i class="fas fa-mountain"></i></span>Le Vallon d'Aïga</a></li>
                <li data-aos="fade-up" data-aos-delay="450"><a href="#oikos"><span class="sommaire-icone"><i class="fas fa-tractor"></i></span>L'Oïkos</a></li>
                <li data-aos="fade-up" data-aos-delay="600"><a href="#transi-jeunes"><span class="sommaire-icone"><i class="fas fa-users"></i></span>Le Transi-Jeunes</a></li>
                <li data-aos="fade-up" data-aos-delay="750"><a href="#manifestations"><span class="sommaire-icone"><i class="fas fa-certificate"></i></span>Manifestations vertes</a></li>
            </ul>
        </div>
    </section>

    <!-- Le Vallon d'Aïga : version courte, qui renvoie vers le site du Vallon
         (texte complet de l'ancien site dans kpsens-brouillon/vallon.php) -->
    <section id="vallon">
        <?= croquis('montagne', 'croquis-terre taille-md pos-top-right') ?>
        <div class="container">
            <div class="text-block" data-aos="fade-up">
                <h2 class="soft-title">Le Vallon d'Aïga</h2>
            </div>

            <div class="blocs-alternes">
                <div class="zigzag-row" data-aos="fade-up">
                    <div class="zigzag-content">
                        <p>L'association Kpsens a été créée en 2013 pour porter un projet de centre d'accueil. Deux ans plus tard, il devient réalité&nbsp;: le Vallon d'Aïga, éco-lieu au cœur des Pyrénées ariégeoises, dédié à l'éveil et à la transmission. Il fait partie des <a class="simple-link" href="https://tierslieuxariege.gogocarto.fr/map#/carte/@42.88,1.16,10z?cat=all" target="_blank" rel="noopener">tiers-lieux d'Ariège</a>.</p>
                        <p>Le centre est aujourd'hui géré par une coopérative, la SCIC KPcentre, qui existe aux côtés de l'association. Pour comprendre ce choix, lisez <a class="simple-link" href="blog/la-societe-cooperative-dinteret-collectif">notre article sur les SCIC</a>.</p>
                        <a href="https://www.vallon-aiga.com/accueil" class="btn-ghost"><i class="fas fa-arrow-right"></i>&nbsp; Découvrir le Vallon d'Aïga</a>
                    </div>
                    <div class="zigzag-visual">
                        <img class="photo-card" src="assets/images/vallon.avif" alt="Le Vallon d'Aïga">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- L'Oïkos (texte condensé, original dans kpsens-brouillon/oikos.php) -->
    <section id="oikos" class="section-blanche">
        <?= croquis('fleur', 'croquis-terre taille-md pos-top-left') ?>
        <div class="container">
            <div class="text-block" data-aos="fade-up">
                <h2 class="soft-title">L'Oïkos, la ferme des transitions</h2>
                <p>«&nbsp;Oïkos&nbsp;»&nbsp;: en grec, l'ensemble des biens et des humains rattachés à un même lieu d'habitation et de production. Au Vallon d'Aïga, cette ferme pédagogique veut contribuer à une ceinture alimentaire autour de Tarascon-sur-Ariège&nbsp;: une alimentation locale, saine et créatrice de liens.</p>
            </div>

            <!-- Les quatre projets de la ferme, présentés comme les valeurs de l'association -->
            <ul class="valeurs-list">
                <li data-aos="fade-up" data-aos-delay="0">
                    <span class="valeur-icon"><i class="fas fa-bread-slice"></i></span>
                    <div>
                        <h3>Un four à pain</h3>
                        <p>Construit en matériaux naturels, pour des pains, brioches et pizzas cuits au feu de bois, vendus sur place et livrés dans le village.</p>
                    </div>
                </li>
                <li data-aos="fade-up" data-aos-delay="150">
                    <span class="valeur-icon"><i class="fas fa-store"></i></span>
                    <div>
                        <h3>Un espace boutique</h3>
                        <p>Un kiosque au milieu des tilleuls, pour les produits de l'éco-lieu et des producteurs locaux partenaires.</p>
                    </div>
                </li>
                <li data-aos="fade-up" data-aos-delay="0">
                    <span class="valeur-icon"><i class="fas fa-carrot"></i></span>
                    <div>
                        <h3>Un atelier de transformation</h3>
                        <p>Pour transformer et conserver les fruits et légumes cultivés sur place, et confectionner des produits artisanaux.</p>
                    </div>
                </li>
                <li data-aos="fade-up" data-aos-delay="150">
                    <span class="valeur-icon"><i class="fas fa-horse"></i></span>
                    <div>
                        <h3>Balades et soin aux animaux</h3>
                        <p>Deux ânes et un poney shetland, pour transmettre les gestes du soin et découvrir la nature le temps d'une balade.</p>
                    </div>
                </li>
            </ul>

            <div class="text-block" data-aos="fade-up">
                <p>Ces projets sont participatifs&nbsp;: ils associent les écoles, les centres de loisirs, les personnes âgées et les habitants du village.</p>
                <p class="lien-discret"><a href="https://padlet.com/CharlotteKpsens/y38ukbcumt60rwvc" class="simple-link" target="_blank" rel="noopener">Voir le projet en images</a></p>
            </div>
        </div>
    </section>

    <!-- Le Transi-Jeunes (original dans kpsens-brouillon/transi-jeunes.php) -->
    <section id="transi-jeunes">
        <?= croquis('vagues', 'croquis-eau taille-lg pos-bottom-left') ?>
        <div class="container">
            <div class="text-block" data-aos="fade-up">
                <h2 class="soft-title">Le Transi-Jeunes</h2>
                <p>Des missions de service civique pour expérimenter et valoriser la participation des jeunes aux transitions écologiques, sur les territoires d'Ariège.</p>
            </div>

            <div class="blocs-alternes">
                <div class="zigzag-row" data-aos="fade-up">
                    <div class="zigzag-content">
                        <h3>Objectif citoyen</h3>
                        <ul class="custom-list">
                            <li>Initier les jeunes aux outils de co-construction</li>
                            <li>Les consulter et les intégrer dans la construction des politiques publiques</li>
                            <li>Décloisonner les pratiques et diffuser les réflexions sur les transitions écologiques</li>
                        </ul>
                        <p>Au quotidien&nbsp;: une formation-action avec des professionnels et des élus, des animations avec les collectivités, un soutien aux réseaux de transition, et la vie collective du Vallon d'Aïga.</p>
                        <p class="lien-discret"><a href="https://padlet.com/atoutdiversite/jh34jba76e5xland" class="simple-link" target="_blank" rel="noopener">Voir le projet en images</a></p>
                    </div>
                    <div class="zigzag-visual">
                        <!-- Photo provisoire, à remplacer par une photo du Transi-Jeunes -->
                        <img class="photo-card" src="assets/images/enfants.avif" alt="">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Manifestations vertes -->
    <section id="manifestations" class="section-blanche">
        <?= croquis('boucles', 'croquis-eau taille-md pos-bottom-right') ?>
        <div class="container">
            <div class="text-block" data-aos="fade-up">
                <h2 class="soft-title">Manifestations vertes</h2>
            </div>

            <div class="blocs-alternes">
                <div class="zigzag-row" data-aos="fade-up">
                    <div class="zigzag-content">
                        <p>Kpsens a porté la reprise du label Manifestations vertes, qui distingue les événements respectueux de l'environnement. Membre du comité technique, elle labellise les événements qui y entrent pour la première fois et renouvelle les labels sur le Pays de Tarascon-sur-Ariège. Depuis 2024, elle accompagne aussi le label dans sa structuration interne.</p>
                        <p class="lien-discret"><a href="https://ariegenature.fr/accompagnement-des-territoires/manifestations-vertes/" class="simple-link" target="_blank" rel="noopener">Découvrir le label</a></p>
                    </div>
                    <div class="zigzag-visual">
                        <img class="photo-card is-logo" src="assets/images/partenaires/logo-manifestations-vertes.jpg" alt="Les quatre logos du label Manifestations vertes, un par niveau d'engagement">
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
