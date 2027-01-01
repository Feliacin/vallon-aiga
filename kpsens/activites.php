<?php
    $pageTitle = "Les activités - Kpsens";
    $metaDesc = "Séjours d'éducation au développement durable, accompagnement de projets, événements culturels, soin à la nature et réseaux solidaires : les activités de Kpsens.";
    $loadAOS = true; // animations d'apparition au défilement, comme sur le Vallon
    require_once 'includes/croquis.php';
    include 'includes/header.php';
?>

<main>
    <!-- Les sections alternent fond blanc (classe "section-blanche") et fond gris (par défaut) -->
    <section>
        <div class="container">
            <div class="text-block intro-fade-in">
                <h1>Les activités</h1>
                <p>Kpsens est actrice de l'éducation à l'environnement et au développement durable en Ariège. Depuis le Vallon d'Aïga, elle sensibilise, forme, accompagne et rassemble.</p>
            </div>

            <div class="separator-horizontal"></div>

            <!-- Sommaire : chaque pastille renvoie à sa section plus bas ; elles apparaissent l'une après l'autre -->
            <ul class="sommaire">
                <li data-aos="fade-up" data-aos-delay="300"><a href="#sejours"><span class="sommaire-icone"><i class="fas fa-child"></i></span>Séjours EDD</a></li>
                <li data-aos="fade-up" data-aos-delay="450"><a href="#accompagnement"><span class="sommaire-icone"><i class="fas fa-route"></i></span>Accompagnement de projets</a></li>
                <li data-aos="fade-up" data-aos-delay="600"><a href="#evenements"><span class="sommaire-icone"><i class="fas fa-music"></i></span>Événements culturels</a></li>
                <li data-aos="fade-up" data-aos-delay="750"><a href="#nature"><span class="sommaire-icone"><i class="fas fa-seedling"></i></span>Soin à la nature</a></li>
                <li data-aos="fade-up" data-aos-delay="900"><a href="#reseaux"><span class="sommaire-icone"><i class="fas fa-hands-helping"></i></span>Réseaux solidaires</a></li>
            </ul>
        </div>
    </section>

    <!-- Séjours EDD (texte de l'ancienne page « Séjours EDD ») -->
    <section id="sejours">
        <?= croquis('avion', 'croquis-terre taille-lg pos-top-right') ?>
        <div class="container">
            <div class="text-block" data-aos="fade-up">
                <h2 class="soft-title">Séjours EDD</h2>
                <p>EDD, pour <strong>éducation au développement durable</strong>&nbsp;: l'association Kpsens propose des classes découvertes au Vallon d'Aïga pour y sensibiliser les enfants, à travers des ateliers théoriques et pratiques au cœur des montagnes. De la grande section à la 6<sup>e</sup>, à partir de 53&nbsp;€ par jour et par enfant (animations et pension complète).</p>
            </div>

            <div class="text-block" data-aos="fade-up">
                <h3 class="sous-titre">Notre éthique</h3>
                <p>Notre pédagogie est basée sur le travail coopératif et notre priorité est donnée aux enfants et aux interactions plus qu'aux outils et aux processus. Chacune de nos animations s'inscrit dans une démarche de pédagogie active étayée d'apports théoriques, et les enfants, partie prenante à part entière, appréhendent des notions et concepts complexes grâce à une approche ludique.</p>
            </div>

            <div class="text-block" data-aos="fade-up">
                <h3 class="sous-titre">L'EDD de la tête aux pieds&nbsp;!</h3>
            </div>

            <div class="cards-grid layout-sejours">
                <div class="visual-card" data-aos="fade-up" data-aos-delay="0">
                    <img class="card-image is-contain" src="assets/images/sejour-tete.avif" alt="">
                    <div class="card-content">
                        <h3>Séjour «&nbsp;tête&nbsp;»</h3>
                        <ul class="tag-list"><li>Science</li><li>Biodiversité</li><li>Réflexions, débats</li></ul>
                        <p>Découverte de l'EDD à travers les sciences et la technologie, la géographie, mais aussi l'éco-citoyenneté grâce au développement de la pensée critique et l'apprentissage du débat.</p>
                    </div>
                </div>
                <div class="visual-card" data-aos="fade-up" data-aos-delay="150">
                    <img class="card-image is-contain" src="assets/images/sejour-coeur.avif" alt="">
                    <div class="card-content">
                        <h3>Séjour «&nbsp;cœur&nbsp;»</h3>
                        <ul class="tag-list"><li>Artistique</li><li>Palette de couleurs</li><li>Émotions</li></ul>
                        <p>Découverte de l'EDD à travers les arts plastiques, l'éducation musicale, les cinq sens et les émotions&nbsp;: photo, théâtre, cinéma, musique et une approche sensorielle approfondie en lien avec la nature environnante.</p>
                    </div>
                </div>
                <div class="visual-card" data-aos="fade-up" data-aos-delay="300">
                    <img class="card-image is-contain" src="assets/images/sejour-main.avif" alt="">
                    <div class="card-content">
                        <h3>Séjour «&nbsp;main&nbsp;»</h3>
                        <ul class="tag-list"><li>Patrimoine</li><li>Construction</li><li>Humanités</li></ul>
                        <p>Découverte de l'EDD à travers les sciences et la technologie, l'histoire-géographie, mais aussi l'éco-citoyenneté avec les ateliers philo.</p>
                    </div>
                </div>
            </div>

            <div class="text-block" data-aos="fade-up">
                <p><strong>Séjour «&nbsp;YES&nbsp;!&nbsp;»</strong>&nbsp;: découverte des principales thématiques EDD en anglais.</p>
                <p>Nous vous envoyons un devis sur demande.</p>
                <div class="boutons">
                    <a href="mailto:contact@kpsens.com" class="btn-ghost"><i class="fas fa-envelope"></i>&nbsp; Demander un devis</a>
                </div>
                <p class="lien-discret"><a href="assets/docs/dossier-pedagogique-sejours-edd.pdf" class="simple-link" target="_blank" rel="noopener">Consulter le dossier pédagogique</a></p>
            </div>
        </div>
    </section>

    <!-- Accompagnement de projets (essentiel de l'ancienne page, original sur l'ancien site kpsens.com) -->
    <section id="accompagnement" class="section-blanche">
        <?= croquis('montagne', 'croquis-eau taille-md pos-bottom-right') ?>
        <div class="container">
            <div class="text-block" data-aos="fade-up">
                <h2 class="soft-title">Accompagnement de projets</h2>
                <p>Vous exercez des responsabilités au sein d'une association, d'une institution ou d'une entreprise, vous souhaitez replacer l'épanouissement de l'être humain au cœur de votre activité, agir autrement ou réaliser un projet&nbsp;: Kpsens est à votre service pour vous accompagner.</p>
            </div>

            <div class="text-block" data-aos="fade-up">
                <p>Lorsque l'on porte un projet, il arrive que l'on se trouve face à des obstacles qui paraissent insolubles, que l'on ait envie de développer de nouvelles activités ou d'opérer des changements, sans savoir comment ni par quel chemin y arriver.</p>
                <p>Le but de nos accompagnements est de répondre ensemble à ce «&nbsp;comment&nbsp;», en respectant l'essence de l'organisation et des personnes qui font appel à nous. Nous apportons un cadre de confiance qui ouvre un espace de dialogue privilégié et facilite le processus d'évolution.</p>
            </div>

            <div class="text-block" data-aos="fade-up">
                <h3 class="sous-titre">Ce que signifie accompagner</h3>
                <p>Accompagner, c'est à la fois «&nbsp;être avec&nbsp;» et «&nbsp;aller vers&nbsp;»&nbsp;: un chemin et une relation, fondés sur le partage. Nous allons là où vont les organisations et les personnes, qui ne peuvent être accompagnées que vers elles-mêmes, vers leur propre raison d'être.</p>
                <p>L'autonomie compte beaucoup pour nous&nbsp;: notre objectif est d'apporter des clés et des balises sur le chemin de la transformation, pour que vous vous les appropriiez durablement.</p>
            </div>

            <div class="deux-listes">
                <div data-aos="fade-up">
                    <h3>Ce que nous garantissons</h3>
                    <ul class="custom-list">
                        <li>Un accompagnement sur mesure, adapté à vos besoins</li>
                        <li>Un cadre de confiance solide</li>
                        <li>Un espace d'échange et de dialogue privilégié</li>
                    </ul>
                </div>
                <div data-aos="fade-up" data-aos-delay="150">
                    <h3>Nos services complémentaires</h3>
                    <ul class="custom-list">
                        <li>La facilitation de vos réunions, séminaires et ateliers de travail</li>
                        <li>L'organisation de forums ouverts</li>
                        <li>L'animation d'ateliers de dynamique de groupe</li>
                    </ul>
                </div>
            </div>

            <div class="text-block" data-aos="fade-up">
                <p>Associations et porteurs de projets&nbsp;: nous sommes référencés dans différents dispositifs qui peuvent financer votre accompagnement.</p>
                <div class="boutons">
                    <a href="mailto:contact@kpsens.com" class="btn-ghost"><i class="fas fa-envelope"></i>&nbsp; Parlons de votre projet</a>
                </div>
                <p class="lien-discret"><a href="boite-a-outils" class="simple-link">Découvrir notre boîte à outils</a></p>
            </div>
        </div>
    </section>

    <!-- Événements culturels -->
    <section id="evenements">
        <?= croquis('etoile', 'croquis-eau taille-md pos-top-left') ?>
        <div class="container">
            <div class="text-block" data-aos="fade-up">
                <h2 class="soft-title">Événements culturels</h2>
                <p>Tout au long de l'année, Kpsens organise des événements pour promouvoir l'accès à la culture pour tous en zone rurale.</p>
            </div>

            <!-- Deux blocs alternés : texte à gauche puis texte à droite -->
            <div class="blocs-alternes">
                <div class="zigzag-row" data-aos="fade-up">
                    <div class="zigzag-content">
                        <h3>Slow Festival</h3>
                        <p>Trois jours hors du temps, rythmés par de nombreux concerts, foisonnant d'ateliers, de rencontres, de partages de savoirs et de spectacles, pour dynamiser nos esprits, grandir et nous mettre en mouvement.</p>
                    </div>
                    <div class="zigzag-visual">
                        <!-- IMAGE DE DÉMONSTRATION (tirée au hasard sur picsum.photos), à remplacer par une photo du festival -->
                        <img class="photo-card" src="https://picsum.photos/seed/slow-festival/900/600" alt="">
                    </div>
                </div>

                <div class="zigzag-row" data-aos="fade-up">
                    <div class="zigzag-content">
                        <h3>Marchés de la Lune</h3>
                        <p>Un marché mensuel qui met à l'honneur l'artisanat local, au cœur d'un lieu entouré de nature.</p>
                    </div>
                    <div class="zigzag-visual">
                        <!-- IMAGE DE DÉMONSTRATION (tirée au hasard sur picsum.photos), à remplacer par une photo du marché -->
                        <img class="photo-card" src="https://picsum.photos/seed/marche-lune/900/600" alt="">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Soin à la nature : texte à gauche, photo à droite -->
    <section id="nature" class="section-blanche">
        <?= croquis('fleur', 'croquis-terre taille-md pos-top-right') ?>
        <div class="container">
            <div class="text-block" data-aos="fade-up">
                <h2 class="soft-title">Soin à la nature</h2>
            </div>

            <div class="blocs-alternes">
            <div class="zigzag-row" data-aos="fade-up">
                <div class="zigzag-content">
                    <p>Kpsens entretient les extérieurs du Vallon d'Aïga, soit environ cinq hectares de terre.</p>
                    <p>Il s'agit de prendre soin des terres et des animaux, de cultiver le potager d'inspiration permaculture et de construire ce qui contribue au bien-être de la nature environnante&nbsp;: cabanes aux ânes, serres…</p>
                </div>
                <div class="zigzag-visual">
                    <img class="photo-card" src="assets/images/ane.avif" alt="Un âne du Vallon d'Aïga">
                </div>
            </div>
            </div>
        </div>
    </section>

    <!-- Réseaux solidaires : logos cliquables, comme sur la page éthique du Vallon -->
    <section id="reseaux">
        <?= croquis('vagues', 'croquis-terre taille-md pos-bottom-right') ?>
        <div class="container">
            <div class="text-block" data-aos="fade-up">
                <h2 class="soft-title">Réseaux solidaires</h2>
                <p>L'association est membre active de plusieurs réseaux et contribue à la création d'un réseau départemental porté par l'ANA.</p>
            </div>

            <div class="partners-text-grid">
                <a class="partner" href="https://colibris-lemouvement.org/" target="_blank" rel="noopener" data-aos="fade-up" data-aos-delay="0">
                    <div class="logo-wrapper">
                        <img src="assets/images/partenaires/logo-colibris.svg" alt="Mouvement Colibris">
                    </div>
                    <p>Mouvement citoyen pour une société écologique et solidaire.</p>
                </a>
                <a class="partner" href="https://paysdemirepoixentransition.wordpress.com/" target="_blank" rel="noopener" data-aos="fade-up" data-aos-delay="150">
                    <div class="logo-wrapper">
                        <img class="logo-fond-blanc" src="assets/images/partenaires/logo-mirepoix-transition.avif" alt="Pays de Mirepoix en Transition(s)">
                    </div>
                    <p>Collectif citoyen du Pays de Mirepoix.</p>
                </a>
                <a class="partner" href="https://graine-occitanie.org/" target="_blank" rel="noopener" data-aos="fade-up" data-aos-delay="300">
                    <div class="logo-wrapper">
                        <img src="assets/images/partenaires/logo-graine.avif" alt="GRAINE Occitanie">
                    </div>
                    <p>Réseau régional d'éducation à l'environnement.</p>
                </a>
                <a class="partner" href="https://www.le-mes.org/" target="_blank" rel="noopener" data-aos="fade-up" data-aos-delay="0">
                    <div class="logo-wrapper">
                        <img src="assets/images/partenaires/logo-MES.avif" alt="Mouvement pour l'Économie Solidaire">
                    </div>
                    <p>Mouvement pour l'Économie Solidaire.</p>
                </a>
                <a class="partner" href="https://ariegenature.fr/" target="_blank" rel="noopener" data-aos="fade-up" data-aos-delay="150">
                    <div class="logo-wrapper">
                        <img src="assets/images/partenaires/logo-Ana.avif" alt="ANA - Conservatoire d'espaces naturels Ariège">
                    </div>
                    <p>Association des naturalistes d'Ariège, conservatoire d'espaces naturels.</p>
                </a>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
