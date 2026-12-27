<?php
    require_once 'includes/blog.php';

    // Recherche de l'article demandé (?slug=...)
    $slug  = $_GET['slug'] ?? '';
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
                        <a href="blog.php" class="btn-ghost"><i class="fas fa-arrow-left"></i>&nbsp; Retour au blog</a>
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

            <div class="separator-horizontal"></div>

            <?php if ($showCover): ?>
                <div class="article-cover" data-aos="fade-up">
                    <img src="<?= e($post['image']) ?>" alt="">
                </div>
            <?php endif; ?>
        </div>
    </section>

    <section>
        <div class="container">
            <article class="prose">
                <?= $post['content'] /* HTML repris de l'ancien site, déjà nettoyé */ ?>
            </article>

            <nav class="article-nav" aria-label="Autres articles">
                <?php if ($older): ?>
                    <a class="nav-prev" href="article.php?slug=<?= e($older['slug']) ?>">
                        <small><i class="fas fa-arrow-left"></i> Article précédent</small>
                        <strong><?= e($older['title']) ?></strong>
                    </a>
                <?php endif; ?>
                <?php if ($newer): ?>
                    <a class="nav-next" href="article.php?slug=<?= e($newer['slug']) ?>">
                        <small>Article suivant <i class="fas fa-arrow-right"></i></small>
                        <strong><?= e($newer['title']) ?></strong>
                    </a>
                <?php endif; ?>
            </nav>

            <div class="back-link">
                <a href="blog.php" class="btn-ghost"><i class="fas fa-arrow-left"></i>&nbsp; Tous les articles</a>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
