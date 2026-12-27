<?php
// Actions de l'administration du blog : envoi d'image, enregistrement et suppression d'un article.
require __DIR__ . '/garde.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// Un envoi trop lourd arrive vide : PHP a tout rejeté avant même de lire le formulaire
if (empty($_POST) && empty($_FILES)) {
    http_response_code(413);
    exit('Envoi trop lourd pour le serveur.');
}

check_token();

function back(string $type, string $message, string $extra = ''): void
{
    $_SESSION['message'] = [$type, $message];
    header('Location: index.php' . $extra);
    exit;
}

// --- ENVOI D'UNE IMAGE (appelé par l'éditeur) ---
if (isset($_POST['upload'])) {
    header('Content-Type: application/json; charset=utf-8');
    $file = $_FILES['image'] ?? null;

    if (!$file || $file['error'] !== UPLOAD_ERR_OK) {
        echo json_encode(['error' => "L'image n'a pas pu être envoyée (fichier trop lourd ?)."]);
        exit;
    }

    // Le type est lu dans le fichier lui-même, pas dans son nom
    $types = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif', 'image/avif' => 'avif'];
    $mime  = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if (!isset($types[$mime])) {
        echo json_encode(['error' => 'Ce fichier n\'est pas une image (JPEG, PNG, WebP, GIF ou AVIF).']);
        exit;
    }

    $name = date('Y-m') . '-' . slugify(pathinfo($file['name'], PATHINFO_FILENAME)) . '-' . substr(bin2hex(random_bytes(3)), 0, 5) . '.' . $types[$mime];
    if (!is_dir(IMAGES_DIR)) { mkdir(IMAGES_DIR, 0755, true); }

    if (!move_uploaded_file($file['tmp_name'], IMAGES_DIR . '/' . $name)) {
        echo json_encode(['error' => "L'image n'a pas pu être enregistrée sur le serveur."]);
        exit;
    }
    echo json_encode(['path' => 'assets/blog/' . $name]);
    exit;
}

// --- ENVOI D'UN DOCUMENT : PDF ou enregistrement audio (appelé par l'éditeur) ---
if (isset($_POST['upload_doc'])) {
    header('Content-Type: application/json; charset=utf-8');
    $file = $_FILES['document'] ?? null;

    if (!$file || $file['error'] !== UPLOAD_ERR_OK) {
        echo json_encode(['error' => "Le document n'a pas pu être envoyé : il est sans doute trop lourd pour le serveur (limite : " . ini_get('upload_max_filesize') . ")."]);
        exit;
    }

    // Seuls ces types sont acceptés ; l'extension enregistrée est la nôtre, jamais celle d'un script
    $ext  = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $audio = in_array($ext, ['mp3', 'm4a', 'ogg', 'wav'], true)
          && (strpos($mime, 'audio/') === 0 || in_array($mime, ['application/octet-stream', 'video/mp4', 'application/ogg'], true));
    $pdf   = $ext === 'pdf' && $mime === 'application/pdf';

    if (!$audio && !$pdf) {
        echo json_encode(['error' => 'Type de fichier non accepté : envoyez un PDF ou un fichier audio (MP3, M4A, OGG, WAV).']);
        exit;
    }

    $folder = $audio ? 'assets/audio' : 'assets/docs/blog';
    $dir    = __DIR__ . '/../' . $folder;
    $name   = date('Y-m') . '-' . slugify(pathinfo($file['name'], PATHINFO_FILENAME)) . '-' . substr(bin2hex(random_bytes(3)), 0, 5) . '.' . $ext;
    if (!is_dir($dir)) { mkdir($dir, 0755, true); }

    if (!move_uploaded_file($file['tmp_name'], $dir . '/' . $name)) {
        echo json_encode(['error' => "Le document n'a pas pu être enregistré sur le serveur."]);
        exit;
    }
    echo json_encode(['path' => $folder . '/' . $name, 'kind' => $audio ? 'audio' : 'pdf', 'name' => pathinfo($file['name'], PATHINFO_FILENAME)]);
    exit;
}

$posts = load_posts(true); // brouillons compris, sinon ils seraient perdus à l'enregistrement

// --- SUPPRESSION D'UN ARTICLE ---
if (isset($_POST['delete'])) {
    $slug  = (string) $_POST['delete'];
    $kept  = array_filter($posts, fn($p) => $p['slug'] !== $slug);

    if (count($kept) === count($posts)) { back('error', 'Article introuvable.'); }
    if (!save_posts($kept))             { back('error', "L'article n'a pas pu être supprimé (fichier non modifiable)."); }
    back('success', 'Article supprimé.');
}

// --- ENREGISTREMENT (nouvel article ou modification) ---
$original = (string) ($_POST['slug'] ?? '');
$title    = trim((string) ($_POST['title'] ?? ''));
$date     = (string) ($_POST['date'] ?? '');
$category = trim((string) ($_POST['category'] ?? ''));
$content  = clean_html((string) ($_POST['content'] ?? ''));
$excerpt  = trim((string) ($_POST['excerpt'] ?? ''));
$image    = (string) ($_POST['image'] ?? '');
$status   = ($_POST['submit_action'] ?? '') === 'draft' ? 'brouillon' : 'publie';

$retour = $original !== '' ? '?edit=' . urlencode($original) : '';

if ($title === '' || $content === '' || $category === '') {
    back('error', 'Le titre, la catégorie et le texte sont obligatoires.', $retour);
}
$d = DateTime::createFromFormat('Y-m-d', $date);
if (!$d || $d->format('Y-m-d') !== $date) {
    back('error', 'La date est invalide.', $retour);
}
// L'image de couverture ne peut être qu'un fichier du dossier des images du blog
if ($image !== '' && !preg_match('#^assets/blog/[A-Za-z0-9._-]+$#', $image)) {
    $image = '';
}

$post = [
    'slug'     => $original,
    'title'    => $title,
    'date'     => $date,
    'category' => $category,
    'excerpt'  => $excerpt !== '' ? $excerpt : make_excerpt($content),
    'image'    => $image,
    'content'  => $content,
    'status'   => $status,
];

$slugs = array_column($posts, 'slug');

if ($original !== '') {
    // Modification : l'adresse de l'article ne change pas, pour ne casser aucun lien
    $index = array_search($original, $slugs, true);
    if ($index === false) { back('error', 'Article introuvable.'); }
    $posts[$index] = $post;
    $message = $status === 'brouillon' ? 'Brouillon enregistré.' : 'Article modifié et publié.';
} else {
    // Nouvel article : adresse tirée du titre, rendue unique si besoin
    $base = slugify($title);
    $slug = $base;
    for ($n = 2; in_array($slug, $slugs, true); $n++) { $slug = $base . '-' . $n; }
    $post['slug'] = $slug;
    $posts[] = $post;
    $message = $status === 'brouillon' ? 'Brouillon enregistré : il n\'apparaît pas encore sur le site.' : 'Article publié.';
}

if (!save_posts($posts)) {
    back('error', "L'article n'a pas pu être enregistré (fichier non modifiable).", $retour);
}
back('success', $message);
