<?php
// Fonctions du blog, partagées par blog.php, article.php et l'accueil.
// Les articles sont dans data/posts.json (un bloc par article : slug, title, date,
// category, excerpt, image, content, status : « publie » ou « brouillon »).

/** Échappe un texte pour l'affichage HTML. */
function e(?string $text): string
{
    return htmlspecialchars($text ?? '', ENT_QUOTES, 'UTF-8');
}

/** Vrai si l'article est un brouillon, que seule l'administration voit. */
function is_draft(array $post): bool
{
    return ($post['status'] ?? 'publie') === 'brouillon';
}

/**
 * Articles du blog, du plus récent au plus ancien.
 * Les brouillons ne sont rendus que si on les demande (administration).
 */
function load_posts(bool $withDrafts = false): array
{
    static $posts = null;
    if ($posts === null) {
        $json  = @file_get_contents(__DIR__ . '/../data/posts.json');
        $posts = $json ? (json_decode($json, true) ?: []) : [];
        usort($posts, fn($a, $b) => strcmp($b['date'], $a['date']));
    }
    return $withDrafts ? $posts : array_values(array_filter($posts, fn($p) => !is_draft($p)));
}

/** "2026-12-05" → "5 décembre 2026" */
function fr_date(string $date): string
{
    $months = ['janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet',
               'août', 'septembre', 'octobre', 'novembre', 'décembre'];
    [$y, $m, $d] = array_map('intval', explode('-', $date));
    return ($d === 1 ? '1er' : $d) . ' ' . $months[$m - 1] . ' ' . $y;
}

// Image montrée sur la carte d'un article qui n'en a pas
const DEFAULT_POST_IMAGE = 'assets/images/article-defaut.webp';

/** Carte d'un article. $delay : retard d'apparition en millisecondes. */
function render_post_card(array $post, int $delay = 0): void
{
    // Article sans image : on montre l'image par défaut si elle existe (assets/images/article-defaut.webp)
    $image = $post['image'] ?? '';
    if ($image === '' && is_file(__DIR__ . '/../' . DEFAULT_POST_IMAGE)) $image = DEFAULT_POST_IMAGE;
    ?>
    <a href="blog/<?= e($post['slug']) ?>" class="visual-card" data-aos="fade-up" data-aos-delay="<?= $delay ?>">
        <?php if ($image !== ''): ?>
            <div class="card-image-wrap">
                <img class="card-image" src="<?= e($image) ?>" alt="" loading="lazy">
            </div>
        <?php else: ?>
            <div class="card-placeholder"><i class="fas fa-seedling"></i></div>
        <?php endif; ?>
        <div class="card-content">
            <div class="card-meta">
                <span><?= e($post['category']) ?></span>
                <span class="card-date"><?= e(fr_date($post['date'])) ?></span>
            </div>
            <h3><?= e($post['title']) ?></h3>
            <p><?= e($post['excerpt']) ?></p>
            <span class="card-more">Lire la suite<i class="fas fa-arrow-right"></i></span>
        </div>
    </a>
    <?php
}

// Marque le premier paragraphe de texte d'un article (pas une image seule) : il porte la lettrine
function with_lead(string $html): string
{
    return preg_replace_callback('#<p>(.*?)</p>#s', function ($m) {
        static $done = false;
        if ($done || trim(strip_tags($m[1])) === '') return $m[0];
        $done = true;
        return '<p class="lead">' . $m[1] . '</p>';
    }, $html);
}
