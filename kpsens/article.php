<?php
    require_once 'includes/blog.php';
    require_once 'includes/croquis.php';

    // Recherche de l'article demandé : l'adresse est blog/son-titre (réécrite par .htaccess en ?slug=son-titre)
    $slug  = $_GET['slug'] ?? '';

    // Ancienne forme d'adresse (article.php?slug=...) : on renvoie vers la nouvelle
    if (is_string($slug) && $slug !== '' && str_contains($_SERVER['REQUEST_URI'] ?? '', 'article.php')) {
        header('Location: blog/' . rawurlencode($slug), true, 301);
        exit;
    }

    // La page est servie depuis blog/… : les liens et les images repartent de la racine du site
    $baseHref = '../';
    $posts = load_posts(true);
    $index = is_string($slug) ? array_search($slug, array_column($posts, 'slug'), true) : false;

    // Un brouillon n'est visible que par une personne connectée à l'administration (aperçu)
    $draft = $index !== false && is_draft($posts[$index]);
    if ($draft) {
        if (isset($_COOKIE[session_name()])) { session_start(); }
        if (empty($_SESSION['jeton'])) { $index = false; }
    }
    if (!$draft) {
        // Pour un article publié, les voisins « précédent / suivant » ignorent les brouillons
        $posts = load_posts();
        $index = is_string($slug) ? array_search($slug, array_column($posts, 'slug'), true) : false;
    }

    if ($index === false) {
        http_response_code(404);
        $pageTitle = "Article introuvable - Kpsens";
        include 'includes/header.php';
        ?>
        <main>
            <section>
                <div class="container">
                    <div class="text-block intro-fade-in">
                        <h1>Article introuvable</h1>
                        <p>Cet article n'existe pas ou a été déplacé.</p>
                        <a href="blog" class="btn-ghost"><i class="fas fa-arrow-left"></i>&nbsp; Retour au blog</a>
                    </div>
                </div>
            </section>
        </main>
        <?php
        include 'includes/footer.php';
        exit;
    }

    $post  = $posts[$index];
    $newer = $draft ? null : ($posts[$index - 1] ?? null);
    $older = $draft ? null : ($posts[$index + 1] ?? null);

    $pageTitle = $post['title'] . " - Kpsens";
    $metaDesc  = $post['excerpt'];
    $loadAOS   = true;
    include 'includes/header.php';

    // L'image de couverture n'est affichée que si elle ne figure pas déjà dans le texte
    $showCover = !empty($post['image']) && strpos($post['content'], $post['image']) === false;
?>

<main>
    <section>
        <div class="container">
            <?php if ($draft): ?>
                <p class="draft-banner"><i class="fas fa-eye-slash"></i> Brouillon : cet aperçu n'est visible que par vous.</p>
            <?php endif; ?>

            <div class="article-header intro-fade-in">
                <div class="article-meta">
                    <span><?= e($post['category']) ?></span>
                    <span class="card-date"><?= e(fr_date($post['date'])) ?></span>
                </div>
                <h1><?= e($post['title']) ?></h1>
            </div>

            <?= croquis('paraphe', 'en-ligne paraphe') ?>

            <?php if ($showCover): ?>
                <div class="article-cover" data-aos="fade-up">
                    <img src="<?= e($post['image']) ?>" alt="">
                </div>
            <?php endif; ?>
        </div>
    </section>

    <section>
        <div class="container">
            <article class="prose" data-aos="fade-up" data-aos-delay="500">
                <?= str_replace('href="#', 'href="blog/' . e($post['slug']) . '#', with_lead($post['content'])) /* HTML déjà nettoyé ; le premier paragraphe de texte reçoit la lettrine */ ?>
            </article>

            <?= croquis('brin', 'en-ligne brin') ?>

            <nav class="article-nav" aria-label="Autres articles" data-aos="fade-up">
                <?php if ($older): ?>
                    <a class="nav-prev" href="blog/<?= e($older['slug']) ?>">
                        <small><i class="fas fa-arrow-left"></i> Article précédent</small>
                        <strong><?= e($older['title']) ?></strong>
                    </a>
                <?php endif; ?>
                <?php if ($newer): ?>
                    <a class="nav-next" href="blog/<?= e($newer['slug']) ?>">
                        <small>Article suivant <i class="fas fa-arrow-right"></i></small>
                        <strong><?= e($newer['title']) ?></strong>
                    </a>
                <?php endif; ?>
            </nav>

            <div class="back-link" data-aos="fade-up">
                <a href="blog" class="btn-ghost"><i class="fas fa-arrow-left"></i>&nbsp; Tous les articles</a>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
