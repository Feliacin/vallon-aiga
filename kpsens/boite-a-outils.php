<?php
    $pageTitle = "La boîte à outils - Kpsens";
    $metaDesc = "Fiches pratiques à télécharger pour animer vos réunions et faire vivre l'intelligence collective : débat en étoile, bâton de parole, vote pondéré…";
    $loadAOS = true; // animations d'apparition au défilement, comme sur le Vallon
    require_once 'includes/croquis.php';
    include 'includes/header.php';
?>

<main>
    <section>
        <?= croquis('etoile', 'croquis-eau taille-md pos-top-right') ?>
        <div class="container">
            <div class="text-block intro-fade-in">
                <h1>La boîte à outils</h1>
                <p>Treize fiches pratiques à télécharger pour animer vos réunions, faciliter la prise de décision et faire vivre l'intelligence collective dans vos groupes.</p>
            </div>

            <div class="separator-horizontal"></div>

            <!-- Une ligne par fiche PDF (fichiers dans assets/docs/outils/) -->
            <ul class="fiches-list">
                <li data-aos="fade-up" data-aos-delay="0"><a href="assets/docs/outils/afom-visuel.pdf" target="_blank" rel="noopener"><span class="fiche-icone"><i class="fas fa-file-pdf"></i></span>AFOM visuel</a></li>
                <li data-aos="fade-up" data-aos-delay="150"><a href="assets/docs/outils/debat-en-etoile.pdf" target="_blank" rel="noopener"><span class="fiche-icone"><i class="fas fa-file-pdf"></i></span>Débat en étoile</a></li>
                <li data-aos="fade-up" data-aos-delay="300"><a href="assets/docs/outils/echange-d-in-formation.pdf" target="_blank" rel="noopener"><span class="fiche-icone"><i class="fas fa-file-pdf"></i></span>Échange d'in-formation</a></li>
                <li data-aos="fade-up" data-aos-delay="0"><a href="assets/docs/outils/animation-de-reunion.pdf" target="_blank" rel="noopener"><span class="fiche-icone"><i class="fas fa-file-pdf"></i></span>Recommandations pour l'animation de réunion</a></li>
                <li data-aos="fade-up" data-aos-delay="150"><a href="assets/docs/outils/j-ai-un-probleme.pdf" target="_blank" rel="noopener"><span class="fiche-icone"><i class="fas fa-file-pdf"></i></span>J'ai un problème</a></li>
                <li data-aos="fade-up" data-aos-delay="300"><a href="assets/docs/outils/jeux-cooperatifs.pdf" target="_blank" rel="noopener"><span class="fiche-icone"><i class="fas fa-file-pdf"></i></span>Jeux coopératifs</a></li>
                <li data-aos="fade-up" data-aos-delay="0"><a href="assets/docs/outils/baton-de-parole.pdf" target="_blank" rel="noopener"><span class="fiche-icone"><i class="fas fa-file-pdf"></i></span>Le bâton de parole</a></li>
                <li data-aos="fade-up" data-aos-delay="150"><a href="assets/docs/outils/vote-pondere.pdf" target="_blank" rel="noopener"><span class="fiche-icone"><i class="fas fa-file-pdf"></i></span>Le vote pondéré</a></li>
                <li data-aos="fade-up" data-aos-delay="300"><a href="assets/docs/outils/metaphores-visuelles.pdf" target="_blank" rel="noopener"><span class="fiche-icone"><i class="fas fa-file-pdf"></i></span>Les métaphores visuelles</a></li>
                <li data-aos="fade-up" data-aos-delay="0"><a href="assets/docs/outils/mandala-holistique.pdf" target="_blank" rel="noopener"><span class="fiche-icone"><i class="fas fa-file-pdf"></i></span>Mandala holistique</a></li>
                <li data-aos="fade-up" data-aos-delay="150"><a href="assets/docs/outils/meteo-des-humeurs.pdf" target="_blank" rel="noopener"><span class="fiche-icone"><i class="fas fa-file-pdf"></i></span>Météo des humeurs</a></li>
                <li data-aos="fade-up" data-aos-delay="300"><a href="assets/docs/outils/carte-mentale.pdf" target="_blank" rel="noopener"><span class="fiche-icone"><i class="fas fa-file-pdf"></i></span>Mindmap ou carte mentale</a></li>
                <li data-aos="fade-up" data-aos-delay="0"><a href="assets/docs/outils/prince-princesse.pdf" target="_blank" rel="noopener"><span class="fiche-icone"><i class="fas fa-file-pdf"></i></span>Prince / Princesse</a></li>
            </ul>

            <div class="text-block" data-aos="fade-up">
                <h2 class="sous-titre">Envie d'aller plus loin&nbsp;?</h2>
                <p>Nous facilitons vos réunions, séminaires et ateliers de travail, et formons vos équipes aux outils coopératifs.</p>
                <div class="boutons">
                    <a href="activites#accompagnement" class="btn-ghost"><i class="fas fa-route"></i>&nbsp; Nos accompagnements</a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
