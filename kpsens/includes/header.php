<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? "Kpsens"; ?></title>
    <meta name="description" content="<?php echo $metaDesc ?? "L'association Kpsens"; ?>">

    <?php if (!empty($loadAOS)): ?>
        <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <?php endif; ?>

    <?php if (!empty($baseHref)): /* pages rangées dans un sous-dossier (admin/) */ ?>
        <base href="<?= $baseHref ?>">
    <?php endif; ?>

    <link rel="icon" type="image/png" href="assets/images/favicon.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">

    <link rel="stylesheet" href="css/style.css">
    <?php if (!empty($extraCss)): ?>
        <link rel="stylesheet" href="<?= $extraCss ?>">
    <?php endif; ?>
    <!-- Sans JavaScript, les dessins en calques restent visibles -->
    <noscript><style>.dessin img { opacity: 1; transform: none; }</style></noscript>
</head>

<body>
    <header<?= !empty($headerClass) ? ' class="' . $headerClass . '"' : '' ?>>
        <div class="container">
            <img class="logo" id="logo-kpsens" src="assets/images/logo-kpsens.avif" alt="Logo de Kpsens">

            <div class="menu-toggle" id="mobile-menu-btn">
                <i class="fas fa-bars"></i>
            </div>
            <div class="nav-container" id="nav-menu">
                <h2><?= $headerTitle ?? 'Contribuer, Accompagner, Promouvoir' ?></h2>
                <nav>
                    <ul>
                        <li><a href="./">Accueil</a></li>
                        <li><a href="association">L'association</a></li>
                        <li><a href="activites">Les activités</a></li>
                        <li><a href="realisations">Les réalisations</a></li>
                        <li><a href="blog">Le blog</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>
    <script>
        const menuBtn = document.getElementById('mobile-menu-btn');
        const navMenu = document.getElementById('nav-menu');

        menuBtn.addEventListener('click', () => {
            navMenu.classList.toggle('active');

            // Change l'icône de "barres" à "croix" pour fermer
            const icon = menuBtn.querySelector('i');
            icon.classList.toggle('fa-bars');
            icon.classList.toggle('fa-times');
        });

        // Accès discret à l'atelier d'écriture : double-clic sur le logo (comme sur le Vallon).
        const logo = document.getElementById('logo-kpsens');
        logo.addEventListener('dblclick', () => {
            window.location.href = new URL('admin/', document.baseURI).href;
        });
        // Évite que le double-clic ne sélectionne l'image
        logo.addEventListener('mousedown', (e) => e.preventDefault());
    </script>
