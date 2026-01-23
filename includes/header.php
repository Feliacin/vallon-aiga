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
            <div class="nav-container">
                <h2>Se ressourcer au cœur des Pyrénées</h2>
                <nav>
                    <ul>
                        <li><a href="accueil.php">Accueil</a></li>
                        <li><a href="services.php">Nos services</a></li>
                        <li><a href="ethique.php">Notre éthique</a></li>
                        <li><a href="alentours.php">Autour du centre</a></li>
                        <li><a href="evenements.php">Événements</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>