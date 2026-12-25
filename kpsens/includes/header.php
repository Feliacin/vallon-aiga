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

    <link rel="icon" type="image/png" href="assets/images/favicon.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">

    <link rel="stylesheet" href="css/style.css">
    <!-- Sans JavaScript, les dessins en calques restent visibles -->
    <noscript><style>.dessin img { opacity: 1; transform: none; }</style></noscript>
</head>

<body>
    <header>
        <div class="container">
            <a href="index.php">
                <img class="logo" src="assets/images/logo-kpsens.png" alt="Logo de Kpsens">
            </a>

            <div class="menu-toggle" id="mobile-menu-btn">
                <i class="fas fa-bars"></i>
            </div>
            <div class="nav-container" id="nav-menu">
                <h2>Contribuer, Accompagner, Promouvoir</h2>
                <nav>
                    <ul>
                        <li><a href="index.php">Accueil</a></li>
                        <li><a href="association.php">L'association</a></li>
                        <li><a href="activites.php">Les activités</a></li>
                        <li><a href="#">Les réalisations</a></li>
                        <li><a href="#">Le blog</a></li>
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
    </script>
