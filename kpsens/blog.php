<?php
    $pageTitle = "Le blog - Kpsens";
    $metaDesc = "Agenda, dossiers, portraits et regards : l'actualité de l'association Kpsens.";
    $loadAOS = true; // animations d'apparition au défilement, comme sur le Vallon
    require_once 'includes/blog.php';
    require_once 'includes/croquis.php';
    include 'includes/header.php';

    $posts = load_posts();

    // Catégories présentes, de la plus fournie à la moins fournie
    $categories = array_count_values(array_column($posts, 'category'));
    arsort($categories);

    // Filtre par catégorie (?cat=...)
    $cat = $_GET['cat'] ?? '';
    if (!is_string($cat) || !isset($categories[$cat])) { $cat = ''; }
    if ($cat !== '') {
        $posts = array_values(array_filter($posts, fn($p) => $p['category'] === $cat));
    }

    // Pagination (?page=...) : 9 articles par page
    $perPage = 9;
    $pages   = max(1, (int) ceil(count($posts) / $perPage));
    $page    = min($pages, max(1, (int) ($_GET['page'] ?? 1)));
    $visible = array_slice($posts, ($page - 1) * $perPage, $perPage);

    $pageUrl = function (int $n) use ($cat): string {
        $query = array_filter(['cat' => $cat, 'page' => $n > 1 ? $n : null]);
        return 'blog' . ($query ? '?' . http_build_query($query) : '');
    };
?>

<main>
    <section>
        <div class="container">
            <div class="text-block intro-fade-in">
                <h1>Le blog</h1>
                <p>Notre actualité, pour mieux comprendre nos actions&nbsp;: agenda, dossiers de fond, portraits de bénévoles et regards sur la transition.</p>
            </div>

            <div class="separator-horizontal"></div>
        </div>
    </section>

    <section id="articles">
        <?= croquis('boucles', 'croquis-terre taille-md pos-top-right') ?>
        <div class="container">
            <!-- Filtres par catégorie -->
            <ul class="blog-filters" data-aos="fade-up" data-aos-delay="500">
                <li><a href="blog#articles"<?= $cat === '' ? ' class="is-active"' : '' ?>>Tous</a></li>
                <?php foreach ($categories as $name => $count): ?>
                    <li><a href="blog?cat=<?= urlencode($name) ?>#articles"<?= $cat === $name ? ' class="is-active"' : '' ?>><?= e($name) ?></a></li>
                <?php endforeach; ?>
            </ul>

            <div class="cards-grid layout-blog">
                <?php foreach ($visible as $i => $post) { render_post_card($post, ($i < 3 ? 800 : 0) + ($i % 3) * 150); } // la première rangée attend que les filtres soient apparus ?>
            </div>

            <?php if ($pages > 1): ?>
                <nav class="pagination" aria-label="Pages du blog" data-aos="fade-up">
                    <?php if ($page > 1): ?>
                        <a href="<?= e($pageUrl($page - 1)) ?>#articles" aria-label="Page précédente"><i class="fas fa-chevron-left"></i></a>
                    <?php endif; ?>
                    <?php for ($n = 1; $n <= $pages; $n++): ?>
                        <?php if ($n === $page): ?>
                            <span class="is-current"><?= $n ?></span>
                        <?php else: ?>
                            <a href="<?= e($pageUrl($n)) ?>#articles"><?= $n ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>
                    <?php if ($page < $pages): ?>
                        <a href="<?= e($pageUrl($page + 1)) ?>#articles" aria-label="Page suivante"><i class="fas fa-chevron-right"></i></a>
                    <?php endif; ?>
                </nav>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
