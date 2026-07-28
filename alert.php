<?php 
    $pageTitle = "Offre d'emploi : Cuisinier.e - Vallon d'Aïga";
    $metaDesc = "Offre d'emploi pour un poste de cuisinier.e à pourvoir pour la rentrée de septembre.";
    include 'includes/header.php'; 
?>

<!-- Import de PDF.js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>

<!-- 1. AJOUT DU CSS POUR L'EFFET DE FONDUE -->
<style>
    #pdf-wrapper {
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.8s ease-in-out, visibility 0.8s ease-in-out;
    }

    #pdf-wrapper.visible {
        opacity: 1;
        visibility: visible;
    }
</style>

<main>
    <div class="container" style="padding-bottom: var(--space-xl);">
        <section>
            <div class="text-block intro-fade-in">
                <h1>Recherche cuisinier / cuisinière</h1>
                <p>Et oui Mickaël notre super cuisinier s'en va vers de nouvelles aventures... Cependant il reste là en appui alors faites passer l'info s'il vous plait ! <p>
                <p>Pour candidater : envoyer un courriel avec CV et lettre de motivation à contact@vallon-aiga.com. <br>
                <div class="separator-horizontal"></div>
            </div>
        </section>

        <section style="margin-top: var(--space-md); text-align: center;">
            
            <!-- Zone de rendu propre du PDF -->
            <div id="pdf-wrapper" style="max-width: 850px; margin: 0 auto; box-shadow: var(--shadow-sm); border-radius: var(--radius-md); overflow: hidden; background: #fff;">
                <canvas id="pdf-canvas" style="width: 100%; height: auto; display: block;"></canvas>
            </div>

            <!-- Bouton d'action pour télécharger -->
            <div style="margin-top: var(--space-md);">
                <a href="assets/docs/offre-cuisinier.pdf" download class="simple-link" style="font-size: 0.95rem;">
                    <i class="fas fa-file-download"></i> Télécharger l'annonce
                </a>
            </div>
        </section>
    </div>
</main>

<script>
    // Configuration de PDF.js
    const url = 'assets/docs/offre-cuisinier.pdf';
    pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

    // Chargement et rendu
    pdfjsLib.getDocument(url).promise.then(pdf => {
        pdf.getPage(1).then(page => {
            const canvas = document.getElementById('pdf-canvas');
            const context = canvas.getContext('2d');

            // Ajustement de la résolution pour un rendu très net
            const viewport = page.getViewport({ scale: 2 });
            canvas.height = viewport.height;
            canvas.width = viewport.width;

            const renderContext = {
                canvasContext: context,
                viewport: viewport
            };

            // 2. AJOUT DU DÉCLENCHEUR UNE FOIS LE RENDU TERMINÉ
            page.render(renderContext).promise.then(() => {
                setTimeout(() => {
                    document.getElementById('pdf-wrapper').classList.add('visible');
                }, 100);
            });

        });
    }).catch(err => {
        console.error('Erreur lors du chargement du PDF :', err);
    });
</script>

<?php include 'includes/footer.php'; ?>