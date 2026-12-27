<?php
    // Administration du blog : écrire, modifier et supprimer les articles.
    require __DIR__ . '/garde.php';

    $posts = load_posts(true); // brouillons compris

    // Catégories existantes, proposées à la saisie
    $categories = array_count_values(array_column($posts, 'category'));
    arsort($categories);

    // Mode modification (?edit=identifiant)
    $edit = null;
    if (isset($_GET['edit']) && is_string($_GET['edit'])) {
        $index = array_search($_GET['edit'], array_column($posts, 'slug'), true);
        if ($index !== false) { $edit = $posts[$index]; }
    }

    // Message laissé par la dernière action
    $message = $_SESSION['message'] ?? null;
    unset($_SESSION['message']);

    $pageTitle = "Administration du blog - Kpsens";
    $baseHref  = '../';            // cette page est dans admin/ : les chemins repartent du site
    $extraCss  = 'css/admin.css';
    $headerClass = 'admin-header';        // en-tête aux couleurs de l'administration
    $headerTitle = "Atelier d'écriture";  // remplace la devise
    include __DIR__ . '/../includes/header.php';
?>

<main class="admin-container">

    <?php if ($message): ?>
        <p class="admin-message is-<?= e($message[0]) ?>">
            <i class="fas <?= $message[0] === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle' ?>"></i>
            <?= e($message[1]) ?>
        </p>
    <?php endif; ?>

    <!-- ================= FORMULAIRE ================= -->
    <div class="admin-card" id="formulaire">
        <div class="admin-card-header">
            <i class="fas <?= $edit ? 'fa-edit' : 'fa-pen-nib' ?>"></i>
            <h2><?= $edit ? "Modifier l'article" : 'Écrire un nouvel article' ?></h2>
            <?php if ($edit): ?>
                <a class="admin-cancel" href="admin/index.php">Annuler la modification</a>
            <?php endif; ?>
        </div>

        <form class="admin-card-body" id="article-form" action="admin/actions.php" method="POST">
            <input type="hidden" name="jeton" value="<?= e($_SESSION['jeton']) ?>">
            <input type="hidden" name="slug" value="<?= e($edit['slug'] ?? '') ?>">

            <div class="form-grid">
                <div class="full-width">
                    <label for="f-title">Titre</label>
                    <input type="text" id="f-title" name="title" required value="<?= e($edit['title'] ?? '') ?>">
                </div>

                <div>
                    <label for="f-date">Date</label>
                    <input type="date" id="f-date" name="date" required value="<?= e($edit['date'] ?? date('Y-m-d')) ?>">
                </div>

                <div>
                    <label for="f-category">Catégorie</label>
                    <input type="text" id="f-category" name="category" required list="categories" autocomplete="off"
                           placeholder="Choisir ou écrire une nouvelle catégorie" value="<?= e($edit['category'] ?? '') ?>">
                    <datalist id="categories">
                        <?php foreach ($categories as $name => $count): ?>
                            <option value="<?= e($name) ?>"></option>
                        <?php endforeach; ?>
                    </datalist>
                </div>

                <div class="full-width">
                    <label>Image de couverture</label>
                    <input type="hidden" name="image" id="f-image" value="<?= e($edit['image'] ?? '') ?>">
                    <div class="cover-field">
                        <img id="cover-preview" src="<?= e($edit['image'] ?? '') ?>" alt="" <?= empty($edit['image']) ? 'hidden' : '' ?>>
                        <div>
                            <input type="file" id="cover-file" accept="image/*">
                            <button type="button" class="link-button" id="cover-remove" <?= empty($edit['image']) ? 'hidden' : '' ?>>Retirer l'image</button>
                        </div>
                    </div>
                </div>

                <div class="full-width">
                    <label>Texte de l'article</label>
                    <div class="editor">
                        <div class="editor-toolbar">
                            <button type="button" data-cmd="bold" title="Gras"><i class="fas fa-bold"></i></button>
                            <button type="button" data-cmd="italic" title="Italique"><i class="fas fa-italic"></i></button>
                            <button type="button" data-cmd="underline" title="Souligné"><i class="fas fa-underline"></i></button>
                            <span class="sep"></span>
                            <button type="button" data-block="h2" title="Grand titre">Titre</button>
                            <button type="button" data-block="h3" title="Sous-titre">Sous-titre</button>
                            <button type="button" data-block="p" title="Texte normal">Texte</button>
                            <span class="sep"></span>
                            <button type="button" data-cmd="insertUnorderedList" title="Liste à puces"><i class="fas fa-list-ul"></i></button>
                            <button type="button" data-block="blockquote" title="Citation"><i class="fas fa-quote-right"></i></button>
                            <button type="button" data-cmd="insertHorizontalRule" title="Trait de séparation"><i class="fas fa-minus"></i></button>
                            <span class="sep"></span>
                            <button type="button" data-action="link" id="link-button" title="Lien ou vidéo"><i class="fas fa-link"></i></button>
                            <button type="button" data-action="file" title="Insérer une image, un PDF ou un enregistrement audio"><i class="fas fa-paperclip"></i></button>
                            <span class="sep"></span>
                            <button type="button" data-cmd="undo" title="Annuler"><i class="fas fa-undo"></i></button>
                            <button type="button" data-cmd="redo" title="Rétablir"><i class="fas fa-redo"></i></button>
                        </div>
                        <!-- Champ d'adresse du bouton « lien » -->
                        <div class="link-panel" id="link-panel" hidden>
                            <input type="text" inputmode="url" id="link-url" placeholder="https://…" autocomplete="off">
                            <button type="button" class="is-primary" id="link-apply">Valider</button>
                            <button type="button" class="is-danger" id="link-remove" hidden>Retirer le lien</button>
                            <button type="button" id="link-cancel" title="Fermer"><i class="fas fa-times"></i></button>
                        </div>
                        <!-- Le texte se met en forme comme il apparaîtra sur le site -->
                        <div class="editor-area prose" id="editor" contenteditable="true"><?= $edit['content'] ?? '' ?></div>
                    </div>
                    <textarea name="content" id="f-content" hidden></textarea>
                    <input type="file" id="attach-file" accept="image/*,.pdf,.mp3,.m4a,.ogg,.wav,application/pdf,audio/*" hidden>
                    <small class="editor-help">Le trombone insère une image, un PDF (il devient un bouton de téléchargement) ou un enregistrement audio (il devient un lecteur). La chaîne pose un lien sur les mots sélectionnés&nbsp;; sans sélection, l'adresse d'une vidéo YouTube ou Vimeo y devient un lecteur. Limite du serveur&nbsp;: <?= e(ini_get('upload_max_filesize')) ?> par fichier.</small>
                </div>

                <div class="full-width">
                    <label for="f-excerpt">Résumé <small>(affiché sur la carte de l'article ; laissé vide, il reprend le début du texte)</small></label>
                    <textarea id="f-excerpt" name="excerpt" rows="2"><?= e($edit['excerpt'] ?? '') ?></textarea>
                </div>
            </div>

            <div class="form-actions-bar">
                <span id="upload-status"></span>
                <div class="form-buttons">
                    <button type="submit" name="submit_action" value="draft" class="btn-ghost">
                        <i class="fas fa-save"></i>&nbsp; Sauvegarder en brouillon
                    </button>
                    <button type="submit" name="submit_action" value="publish" class="btn-ghost inverted">
                        <i class="fas fa-paper-plane"></i>&nbsp; Publier
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- ================= LISTE DES ARTICLES ================= -->
    <div class="admin-card">
        <div class="admin-card-header">
            <i class="fas fa-stream"></i>
            <h2>Articles (<?= count($posts) ?>)</h2>
        </div>

        <ul class="admin-list">
            <?php foreach ($posts as $post): ?>
                <li>
                    <div class="thumbnail-wrapper">
                        <?php if (!empty($post['image'])): ?>
                            <img src="<?= e($post['image']) ?>" alt="" loading="lazy">
                        <?php else: ?>
                            <i class="fas fa-seedling"></i>
                        <?php endif; ?>
                    </div>
                    <div class="admin-list-text">
                        <strong><?= e($post['title']) ?></strong>
                        <span><?= e($post['category']) ?> · <?= e(fr_date($post['date'])) ?></span>
                    </div>
                    <span class="status-badge status-<?= is_draft($post) ? 'brouillon' : 'publie' ?>"><?= is_draft($post) ? 'Brouillon' : 'Publié' ?></span>
                    <div class="admin-list-actions">
                        <a class="btn-action" href="article.php?slug=<?= e($post['slug']) ?>" target="_blank" title="<?= is_draft($post) ? 'Aperçu du brouillon' : "Voir l'article" ?>"><i class="fas fa-external-link-alt"></i></a>
                        <a class="btn-action" href="admin/index.php?edit=<?= e($post['slug']) ?>#formulaire" title="Modifier"><i class="fas fa-edit"></i></a>
                        <form action="admin/actions.php" method="POST" onsubmit="return confirm('Supprimer définitivement cet article ?');">
                            <input type="hidden" name="jeton" value="<?= e($_SESSION['jeton']) ?>">
                            <input type="hidden" name="delete" value="<?= e($post['slug']) ?>">
                            <button type="submit" class="btn-action btn-delete" title="Supprimer"><i class="fas fa-trash"></i></button>
                        </form>
                    </div>
                </li>
            <?php endforeach; ?>

            <?php if (empty($posts)): ?>
                <li class="is-empty">Aucun article pour l'instant.</li>
            <?php endif; ?>
        </ul>
    </div>
</main>

<script src="js/admin.js"></script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
