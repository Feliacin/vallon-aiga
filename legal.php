<?php 
    $pageTitle = "Mentions légales";
    $metaDesc = "Mentions légales du site Vallon d'Aïga, SCIC à Ornolac - Ussat les bains.";
    $loadAOS = true;
    include 'includes/header.php'; 
?>

<style>
    .legal-section h2 {
        font-size: 1.1rem;
        text-transform: uppercase;
        letter-spacing: 2px;
        margin-bottom: 20px;
        border-bottom: 1px solid var(--color-surface-soft);
        padding-bottom: 8px;
    }

    .legal-section p {
        margin-bottom: 15px;
        font-size: 0.95rem;
    }
</style>

<main>
    <div class="container">
        <section>
            <div class="text-block intro-fade-in">
                <h1>Mentions Légales</h1>
                <p>Informations réglementaires concernant ce site</p>
                <div class="separator-horizontal"></div>
            </div>
        </section>

        <section class="legal-section" data-aos="fade-up" data-aos-delay="800">
            <h2>Édition du site</h2>
            <p>
                Le site <strong>vallon-aiga.com</strong> est édité par la <strong>SCIC SARL Vallon d'Aïga</strong>,<br>
                Société Coopérative d'Intérêt Collectif à capital variable.
            </p>
            <p>
                <strong>Siège social :</strong> 2 chemin du col d'Ussat, 09400 Ornolac - Ussat les bains<br>
                <strong>SIRET :</strong> 82315967800015<br>
                <strong>RCS :</strong> Foix<br>
                <strong>TVA :</strong> FR84823159678
            </p>
            <p>
                <strong>Directeur de la publication :</strong> Charlotte Maurier<br>
                <strong>Contact :</strong> contact@vallon-aiga.com | 05 32 42 95 10
            </p>
        </section>

        <section class="legal-section" data-aos="fade-up">
            <h2>Hébergement</h2>
            <p>
                Ce site est hébergé par la société <strong>OVH SAS</strong>.<br>
                Filiale de la société OVH Groupe SA, immatriculée au RCS de Lille sous le numéro 537 407 926.<br>
                <strong>Siège social :</strong> 2 rue Kellermann, 59100 Roubaix, France<br>
                <strong>Site web :</strong> <a href="https://www.ovhcloud.com" target="_blank" rel="noopener" class="simple-link">www.ovhcloud.com</a>
            </p>
        </section>

        <section class="legal-section" data-aos="fade-up">
            <h2>Données personnelles & Cookies</h2>
            <p>
                Vallon d'Aïga s'engage à ce que la collecte et le traitement de vos données soient conformes au RGPD. 
                Les informations recueillies via nos formulaires sont strictement limitées à la gestion de vos demandes.
            </p>
            <p>
                Vous disposez d'un droit d'accès, de rectification et de suppression de vos données. Pour l'exercer, veuillez nous contacter à l'adresse mentionnée ci-dessus.
            </p>
        </section>
    </div>
</main>

<?php include 'includes/footer.php'; ?>