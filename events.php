<?php 
    $pageTitle = "Événements";
    $metaDesc = "Retrouvez les prochains événements ouverts au public au Vallon d'Aïga : stages, spectacles, conférences et bien plus encore.";
    $loadEvents = true;
    $loadAOS = true;
    include 'includes/header.php'; 
?>

<main>
    <section>
        <div class="container">
            <div class="text-block intro-fade-in">
                <h1>Événements</h1>
                <p>Nous recevons des stages, des spectacles, des conférences tout au long de l'année. Retrouvez ici les prochains événements ouverts au public.</p>
            </div>
            
            <div class="separator-horizontal"></div>
        </div>
    </section>

    <section>
        <div class="container">
            <div id="events-container" class="cards-grid">
            </div>
        </div>
    </section>

    <div id="event-modal" class="modal-overlay">
        <div class="modal-content">
            <button class="close-modal">&times;</button>
            <img src="" id="modal-img" class="modal-header-img" alt="">
            <div class="modal-body">
                <span id="modal-date" style="color:var(--color-brand); font-weight:bold; display:block; margin-bottom:0.5rem;"></span>
                <h2 id="modal-title" style="margin-top:0;"></h2>
                <div id="modal-register-btn" style="margin-bottom: var(--space-lg)"></div>
                
                <div id="modal-desc" style="line-height:1.6; color:var(--text-main);"></div>
            </div>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>