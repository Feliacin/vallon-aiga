<?php
    $pageTitle = "L'association - Kpsens";
    $metaDesc = "Vision, valeurs et missions de l'association Kpsens, créée en 2013 à Ornolac-Ussat-les-Bains (Ariège).";
    $loadAOS = true; // animations d'apparition au défilement, comme sur le Vallon
    require_once 'includes/croquis.php';
    include 'includes/header.php';
?>

<main>
    <section>
        <div class="container">
            <div class="text-block intro-fade-in">
                <h1>L'association</h1>
                <p>Kpsens est une association loi 1901 créée en octobre 2013 à Ornolac-Ussat-les-Bains, en Ariège. Elle repose sur une vision claire, des valeurs fortes et des missions précises.</p>
            </div>

            <div class="separator-horizontal"></div>
        </div>
    </section>

    <!-- Notre vision -->
    <section>
        <?= croquis('boucles', 'croquis-eau taille-md pos-top-right') ?>
        <div class="container">
            <div class="text-block" data-aos="fade-up" data-aos-delay="500">
                <h2 class="soft-title">Notre vision</h2>
                <p>Kpsens unit par la nature, pour la nature, et participe à créer une évolution positive, éprise de cœur et d'humanité. Elle s'appuie sur ce qui est déjà là pour avancer ensemble vers une intelligence collective et le respect de soi.</p>
                <p>Prendre le temps de se ressourcer, de s'alimenter sainement, de vivre simplement en communion avec soi et l'environnement&nbsp;: autant d'éléments essentiels à un vivre ensemble harmonieux. Notre projet&nbsp;: participer à créer une humanité consciente, pour une approche joyeuse de notre futur.</p>
            </div>
        </div>
    </section>

    <!-- Nos valeurs -->
    <section>
        <?= croquis('coeur', 'croquis-terre taille-md pos-bottom-right') ?>
        <div class="container">
            <div class="text-block" data-aos="fade-up">
                <h2 class="soft-title">Nos valeurs</h2>
                <p>Les fondations éthiques de l'association Kpsens sont incarnées dans sept valeurs&nbsp;:</p>
            </div>
            <!-- Versions courtes des sept valeurs (textes d'origine complets conservés dans kpsens-brouillon/association.php) -->
            <ul class="valeurs-list">
                <li data-aos="fade-up" data-aos-delay="0">
                    <span class="valeur-icon"><i class="fas fa-hands-helping"></i></span>
                    <div>
                        <h3>Coopération bienveillante</h3>
                        <p>Travailler ensemble d'égal à égal, en faisant primer l'intérêt collectif sur les intérêts individuels. Une coopération sans calcul, qui valorise la différence de chacun et prend soin de son environnement, humain comme naturel.</p>
                    </div>
                </li>
                <li data-aos="fade-up" data-aos-delay="150">
                    <span class="valeur-icon"><i class="fas fa-leaf"></i></span>
                    <div>
                        <h3>Préservation de l'environnement</h3>
                        <p>L'homme est un produit de la nature&nbsp;: la préserver, c'est se respecter soi et respecter l'autre. Des solutions existent&nbsp;; à nous de les mettre en œuvre, individuellement et collectivement, pour retrouver l'harmonie avec elle.</p>
                    </div>
                </li>
                <li data-aos="fade-up" data-aos-delay="0">
                    <span class="valeur-icon"><i class="fas fa-book-open"></i></span>
                    <div>
                        <h3>Apprentissage perpétuel</h3>
                        <p>On apprend de tout et de tous, tout au long de la vie&nbsp;: chacun reçoit autant qu'il transmet. Apprendre, ce n'est pas seulement accumuler des savoir-faire, c'est aussi apprendre à se connaître pour apprendre à être.</p>
                    </div>
                </li>
                <li data-aos="fade-up" data-aos-delay="150">
                    <span class="valeur-icon"><i class="fas fa-users"></i></span>
                    <div>
                        <h3>Gouvernance collective</h3>
                        <p>Un mode d'organisation et de décision qui représente réellement toutes les parties prenantes. Chacun s'investit dans la décision et en partage la responsabilité, à l'abri des logiques de pouvoir et de domination.</p>
                    </div>
                </li>
                <li data-aos="fade-up" data-aos-delay="0">
                    <span class="valeur-icon"><i class="fas fa-balance-scale"></i></span>
                    <div>
                        <h3>Solidarité équitable</h3>
                        <p>Un devoir moral né de la conscience de notre interdépendance. Elle part d'une perception juste des besoins et vise à rétablir, pour chacun, le droit de disposer de soi-même dignement.</p>
                    </div>
                </li>
                <li data-aos="fade-up" data-aos-delay="150">
                    <span class="valeur-icon"><i class="fas fa-lightbulb"></i></span>
                    <div>
                        <h3>Conscience citoyenne</h3>
                        <p>Se connaître et s'accepter comme individu responsable de ses actes et acteur au service de la communauté. Elle ne reste pas une pensée&nbsp;: elle se vit au quotidien, dans le respect des autres et de l'espace commun.</p>
                    </div>
                </li>
                <li data-aos="fade-up" data-aos-delay="0">
                    <span class="valeur-icon"><i class="fas fa-feather-alt"></i></span>
                    <div>
                        <h3>Simplicité confortable</h3>
                        <p>Redéfinir ses priorités pour satisfaire ses besoins essentiels, avec le sentiment de ne manquer de rien pour vivre bien. Se détacher du superflu, partager équitablement les ressources et retrouver un mode de vie sain.</p>
                    </div>
                </li>
            </ul>
        </div>
    </section>

    <!-- Nos missions -->
    <section id="missions">
        <?= croquis('etoile', 'croquis-terre taille-md pos-top-left') ?>
        <div class="container">
            <div class="text-block" data-aos="fade-up">
                <h2 class="soft-title">Nos missions</h2>
                <p>L'association Kpsens promeut l'apprentissage de la connaissance de soi et de l'intelligence collective au sein d'une démarche profondément durable. Elle contribue également à dynamiser l'espace d'expérimentation sur les terres du Vallon d'Aïga.</p>
            </div>

            <div class="cards-grid layout-services texte-entier">
                <div class="service-card" data-aos="fade-up" data-aos-delay="0">
                    <div class="service-icon"><i class="fas fa-hands-helping"></i></div>
                    <h3>Contribuer</h3>
                    <p>à favoriser la participation active pour un vivre ensemble harmonieux.</p>
                </div>
                <div class="service-card" data-aos="fade-up" data-aos-delay="150">
                    <div class="service-icon"><i class="fas fa-route"></i></div>
                    <h3>Accompagner</h3>
                    <p>les structures dans une démarche solidaire en se recentrant sur l'épanouissement de l'humain.</p>
                </div>
                <div class="service-card" data-aos="fade-up" data-aos-delay="300">
                    <div class="service-icon"><i class="fas fa-leaf"></i></div>
                    <h3>Promouvoir</h3>
                    <p>un mode de vie durable, par la sensibilisation, l'information, la formation et l'accès à la culture en zone rurale.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Notre approche : texte simplifié de l'ancienne page « Approche » (original dans kpsens-brouillon/approche.php),
         en deux blocs alternés, chacun avec une citation -->
    <section id="approche">
        <?= croquis('branche', 'croquis-eau taille-lg pos-bottom-right') ?>
        <div class="container">
            <div class="text-block" data-aos="fade-up">
                <h2 class="soft-title">Notre approche</h2>
            </div>

            <!-- Conteneur des deux blocs : le premier a le texte à gauche, le second à droite -->
            <div class="blocs-alternes">
            <div class="zigzag-row" data-aos="fade-up">
                <div class="zigzag-content">
                    <p>Notre pédagogie est basée sur le travail coopératif&nbsp;: notre priorité est donnée aux personnes et aux interactions plus qu'aux outils et aux processus.</p>
                    <p>Chacune de nos interventions s'inscrit dans une pédagogie active et ludique, étayée d'apports théoriques. Nous apportons avant tout un cadre de travail et de réflexion où chacun peut s'exprimer et expérimenter, dans le respect des singularités.</p>
                </div>
                <div class="zigzag-visual">
                    <div class="quote-visual">
                        <p class="quote-text">
                            Un enfant m'a dit&nbsp;: «&nbsp;je travaille à jouer&nbsp;». Bon début&nbsp;! car il laisse espérer que l'adulte jouera à travailler.
                        </p>
                        <span class="quote-author">Robert Mallet, 1972</span>
                    </div>
                </div>
            </div>

            <div class="zigzag-row" data-aos="fade-up">
                <div class="zigzag-content">
                    <p>Parce que nous sommes tous différents, Kpsens s'applique à faire de cette diversité un facteur puissant d'intelligence collective. C'est pourquoi nous intégrons à nos interventions des ateliers de connaissance de soi et de connaissance de l'autre, principal vecteur du changement.</p>
                    <p>Notre but est de créer de véritables synergies au sein des groupes&nbsp;: que chacun y trouve sa place, tout en ayant conscience de faire partie d'un tout. Il n'y a pas de hiérarchie entre celui qui transmet et celui qui apprend&nbsp;; c'est la richesse des échanges qui fait émerger l'intelligence collective.</p>
                </div>
                <div class="zigzag-visual">
                    <div class="quote-visual">
                        <p class="quote-text">
                            Notre seul moyen de préparer les temps nouveaux, c'est de les préparer déjà en nous.
                        </p>
                        <span class="quote-author">Etty Hillesum, 1943</span>
                    </div>
                </div>
            </div>
            </div>

            <!-- Les statuts : un lien discret, comme sur la page « Notre éthique » du Vallon -->
            <div class="statuts-wrapper" data-aos="fade-up">
                <i class="fas fa-feather-alt decoration-icon"></i>
                <p class="statuts-text">Notre association est transparente par nature.</p>
                <a href="assets/docs/statuts-kpsens.pdf" target="_blank" rel="noopener" class="simple-link">Consulter nos statuts</a>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
