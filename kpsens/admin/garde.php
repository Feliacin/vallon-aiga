<?php
// Garde-fou commun aux pages d'administration.
// L'accès est protégé par le mot de passe du fichier .htaccess de ce dossier.
// Si cette protection venait à manquer sur le serveur (fichier oublié lors d'un envoi),
// l'administration se ferme d'elle-même plutôt que de rester ouverte à tous.

$enLocal    = PHP_SAPI === 'cli-server'; // serveur de développement `php -S`
$identifie  = !empty($_SERVER['REMOTE_USER'])
           || !empty($_SERVER['REDIRECT_REMOTE_USER'])
           || !empty($_SERVER['PHP_AUTH_USER']);

if (!$enLocal && !$identifie) {
    http_response_code(403);
    exit("Accès refusé : la protection par mot de passe de ce dossier n'est pas active.");
}

session_start();
if (empty($_SESSION['jeton'])) {
    $_SESSION['jeton'] = bin2hex(random_bytes(16));
}

require_once __DIR__ . '/../includes/blog.php';

const POSTS_FILE  = __DIR__ . '/../data/posts.json';
const POSTS_BACKUP = __DIR__ . '/../data/posts.sauvegarde.json';
const IMAGES_DIR  = __DIR__ . '/../assets/blog';

/** Vérifie que la demande vient bien d'un formulaire de l'administration. */
function check_token(): void
{
    if (!hash_equals($_SESSION['jeton'], (string) ($_POST['jeton'] ?? ''))) {
        http_response_code(403);
        exit('Session expirée : rechargez la page et recommencez.');
    }
}

/** Enregistre la liste des articles, en gardant une copie de l'état précédent. */
function save_posts(array $posts): bool
{
    usort($posts, fn($a, $b) => strcmp($b['date'], $a['date']));
    $json = json_encode(array_values($posts), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if ($json === false) { return false; }

    if (is_file(POSTS_FILE)) { @copy(POSTS_FILE, POSTS_BACKUP); }

    // Écriture dans un fichier provisoire puis remplacement : jamais de fichier à moitié écrit
    $tmp = POSTS_FILE . '.tmp';
    if (file_put_contents($tmp, $json, LOCK_EX) === false) { return false; }
    return rename($tmp, POSTS_FILE);
}

/** "Fête de l'été !" → "fete-de-l-ete" (sans dépendre de l'extension mbstring) */
function slugify(string $text): string
{
    $text = strtr($text, [
        'à'=>'a','â'=>'a','ä'=>'a','á'=>'a','ã'=>'a','ç'=>'c','é'=>'e','è'=>'e','ê'=>'e','ë'=>'e',
        'î'=>'i','ï'=>'i','í'=>'i','ô'=>'o','ö'=>'o','ó'=>'o','õ'=>'o','ù'=>'u','û'=>'u','ü'=>'u',
        'ú'=>'u','ÿ'=>'y','ñ'=>'n','œ'=>'oe','æ'=>'ae',
        'À'=>'a','Â'=>'a','Ä'=>'a','Ç'=>'c','É'=>'e','È'=>'e','Ê'=>'e','Ë'=>'e','Î'=>'i','Ï'=>'i',
        'Ô'=>'o','Ö'=>'o','Ù'=>'u','Û'=>'u','Ü'=>'u','Œ'=>'oe','Æ'=>'ae',
    ]);
    $text = trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($text)), '-');
    return substr($text, 0, 80) ?: 'article';
}

/** Nettoie le texte d'un article : seules les balises utiles sont gardées. */
function clean_html(string $html): string
{
    $html = strip_tags($html, '<p><br><h2><h3><strong><b><em><i><u><sup><a><ul><ol><li><blockquote><hr><img><figure><figcaption><iframe><audio><div>');
    $html = preg_replace('/\s(on\w+|style|contenteditable)\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html);
    $html = preg_replace('/(href|src)\s*=\s*(["\']?)\s*javascript:[^"\'>\s]*/i', '$1=$2#', $html);
    // Vidéos : seuls les lecteurs YouTube et Vimeo sont gardés
    $html = preg_replace_callback('#<iframe\b[^>]*>(.*?</iframe>)?#is', function ($m) {
        return preg_match('#src="(https://(www\.youtube-nocookie\.com/embed|www\.youtube\.com/embed|player\.vimeo\.com/video)/[A-Za-z0-9_-]+)"#', $m[0], $src)
            ? '<iframe src="' . $src[1] . '" allowfullscreen loading="lazy"></iframe>'
            : '';
    }, $html);
    // Paragraphes vides laissés par l'éditeur
    $html = preg_replace('#<(p|div|h2|h3)>(\s|&nbsp;|<br\s*/?>)*</\1>#i', '', $html);
    return trim($html);
}

/** Résumé tiré du début du texte, quand il n'est pas fourni. */
function make_excerpt(string $html, int $max = 170): string
{
    $text = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags(preg_replace('#</(p|h2|h3|li|div|blockquote|figure)>|<br\s*/?>#i', ' ', $html)), ENT_QUOTES, 'UTF-8')));
    // Les $max premiers caractères, coupés au dernier mot entier
    if (!preg_match('/^(.{1,' . $max . '})(\s|$)/us', $text, $m) || $m[1] === $text) { return $text; }
    return rtrim($m[1], ' ,;:.') . '…';
}
