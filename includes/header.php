<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? "Le Vallon d'Aïga"; ?></title>
    <meta name="description" content="<?php echo $metaDesc ?? 'Bienvenue sur notre site officiel.'; ?>">

    <?php if (!empty($loadSwiper)): ?>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.css">
    <?php endif; ?>
    
    <?php if (!empty($loadAOS)): ?>
        <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <?php endif; ?>
    
    <link rel="icon" type="image/png" href="assets/images/favicon.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <header>
        <div class="container">
            <img src="assets/images/logo.avif" id="ninja-logo" alt="Logo du Vallon d'Aïga">

            <div class="menu-toggle" id="mobile-menu-btn">
                <i class="fas fa-bars"></i>
            </div>
            <div class="nav-container" id="nav-menu">
                <a href="alert.php" class="header-alert">
                    <span class="alert-badge">OFFRE D'EMPLOI</span>
                    <span class="alert-text">Poste de Cuisinier.e</span>
                </a>

                <h2>Se ressourcer au cœur des Pyrénées</h2>
                <nav>
                    <ul>
                        <li><a href="accueil">Accueil</a></li>
                        <li><a href="services">Nos services</a></li>
                        <li><a href="ethique">Notre éthique</a></li>
                        <li><a href="alentours">Autour du centre</a></li>
                        <li><a href="evenements">Événements</a></li>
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