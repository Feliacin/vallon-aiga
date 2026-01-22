<?php
require 'api/db.php'; 

// 1. Récupération de l'événement et sécurisation
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) die("ID d'événement invalide.");

$stmt = $pdo->prepare("SELECT * FROM evenements WHERE id = ?");
$stmt->execute([$id]);
$event = $stmt->fetch();

if (!$event || empty($event['form_config'])) {
    die("Événement introuvable ou formulaire non configuré.");
}

$formConfig = json_decode($event['form_config'], true);

// Fonction utilitaire pour deviner le type d'input
function guessInputType($label) {
    $label = mb_strtolower($label);
    if (strpos($label, 'mail') !== false) return 'email';
    if (strpos($label, 'tél') !== false || strpos($label, 'phone') !== false) return 'tel';
    if (strpos($label, 'date') !== false) return 'date';
    return 'text';
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription - <?= htmlspecialchars($event['title']) ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Inscription à l'événement : <?= htmlspecialchars($event['title']) ?> au Vallon d'Aïga.">
    
    <link rel="icon" type="image/png" href="assets/images/favicon.png">

    <link href="https://fonts.googleapis.com/css2?family=Quattrocento:wght@400;700&family=Sora:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="stylesheet" href="css/style.css">

<style>
    /* --- CSS LOCAL SPÉCIFIQUE AU FORMULAIRE --- */
    
    :root {
        --bg-page: #f8fcf9; /* Fond de page */
        --bg-input: #ffffff; /* Input BLANC pour bien ressortir */
        --border-input: #ced4da; /* Bordure visible */
        --color-brand: #2d5c38; 
        --color-brand-light: #4a7c59;
        --focus-ring: 0 0 0 4px rgba(45, 92, 56, 0.15);
        --radius-std: 8px;
    }

    /* Conteneur simple : juste pour centrer et limiter la largeur globale */
    .form-container-limit {
        max-width: 800px;
        margin: 0 auto;
        padding: 0 20px 80px 20px;
        /* PAS de background ni de box-shadow ici */
    }

    .form-section { 
        margin-bottom: 35px; /* Espace aéré entre les questions */
    }

    /* --- TYPOGRAPHIE & LABEL (Question) --- */
    .main-label {
        display: block;
        font-family: 'Quattrocento', serif; /* Police titre pour la question */
        font-weight: 700; 
        color: var(--color-brand);
        margin-bottom: 12px;
        font-size: 1.15rem;
    }
    
    .required-star { 
        color: #d35400; 
        font-size: 0.8em; 
        vertical-align: top;
    }

    /* --- INPUTS TEXTE (Amélioration Affordance) --- */
    .form-control {
        display: block;
        width: 100%; 
        /* LARGEUR MAÎTRISÉE : L'input ne fait que 500px max pour le confort */
        max-width: 500px; 
        
        padding: 12px 16px;
        background-color: var(--bg-input);
        border: 1px solid var(--border-input);
        border-radius: 6px;
        font-family: 'Sora', sans-serif;
        font-size: 1rem;
        color: #2c3e50;
        transition: all 0.2s ease;
    }

    .form-control:focus {
        outline: none;
        border-color: var(--color-brand);
        box-shadow: var(--focus-ring);
    }

    /* --- RADIOS & CHECKBOXES (Réponses) --- */
    .options-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
    }

    .custom-option { position: relative; cursor: pointer; }
    
    .visually-hidden {
        position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px;
        overflow: hidden; clip: rect(0, 0, 0, 0); border: 0;
    }

    /* Style des boutons choix (Tuiles) */
    .option-card {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 16px;
        background: #fff; /* Fond blanc pour les choix */
        border: 1px solid #dce0dc;
        border-radius: var(--radius-std);
        transition: all 0.2s ease;
    }

    /* Typo des RÉPONSES (Différente des questions) */
    .option-card span {
        font-family: 'Sora', sans-serif;
        font-weight: 400;
        color: #4a5568; 
        font-size: 1rem;
    }

    .custom-option:hover .option-card { 
        border-color: var(--color-brand-light); 
        background: #fff;
    }

    .custom-option input:checked + .option-card {
        border-color: var(--color-brand);
        background-color: #f1f8f4; /* Vert très pâle quand sélectionné */
        box-shadow: 0 2px 5px rgba(45, 92, 56, 0.1);
    }
    
    .custom-option input:checked + .option-card span {
        color: var(--color-brand);
        font-weight: 600;
    }

    .indicator {
        width: 20px; height: 20px;
        border: 2px solid #bdc3c7;
        border-radius: 4px;
        display: flex; align-items: center; justify-content: center;
        background: #fff; flex-shrink: 0;
    }
    .radio-indicator { border-radius: 50%; }

    .custom-option input:checked + .option-card .indicator {
        background: var(--color-brand); border-color: var(--color-brand);
    }

    /* --- INFO & HEADER --- */
    .info-box {
        background: transparent; /* Pas de fond, juste le texte et l'icône */
        color: #5d7385;
        display: flex; gap: 10px; align-items: center;
        font-size: 0.9rem; font-style: italic;
        margin-bottom: 20px;
    }

    .section-separator {
        margin-top: 50px; margin-bottom: 25px;
        display: flex; align-items: center; gap: 15px;
        color: var(--color-brand);
        border-bottom: 2px solid rgba(45, 92, 56, 0.1);
        padding-bottom: 10px;
    }
    .section-separator span {
        font-family: 'Quattrocento', serif;
        font-size: 1.5rem; font-weight: 700;
    }
    
    /* Bouton */
    .btn-submit {
        margin-top: 50px;
        padding: 16px 32px; /* Bouton moins large, pas full width */
        background: var(--color-brand);
        color: white; border: none;
        border-radius: 8px;
        font-size: 1.1rem; font-weight: 600;
        cursor: pointer;
        transition: background-color 0.2s;
        display: inline-flex; align-items: center; gap: 10px;
    }
    .btn-submit:hover { background: var(--color-brand-light); }

    /* --- NOUVEAU STYLE DU TITRE --- */
.registration-header {
    text-align: center;
    padding: 40px 0 20px 0;
}

.inscription-tag {
    display: inline-block;
    font-family: 'Sora', sans-serif;
    text-transform: uppercase;
    letter-spacing: 3px;
    font-size: 0.85rem;
    color: var(--color-brand-light);
    font-weight: 600;
    margin-bottom: 10px;
    padding: 4px 12px;
    border-bottom: 1px solid var(--color-brand-light);
}

.registration-header h1 {
    font-family: 'Quattrocento', serif;
    font-size: 2.8rem; /* Titre imposant */
    color: var(--color-brand);
    margin: 10px 0;
    line-height: 1.2;
}

.separator-custom {
    width: 60px;
    height: 3px;
    background: var(--color-brand-light);
    margin: 20px auto;
    border-radius: 2px;
}


/* On ajuste l'espacement du formulaire maintenant qu'il n'y a plus de carte */
.form-container-limit {
    max-width: 700px;
    margin: 0 auto;
    padding: 20px 20px 80px 20px;
}

/* --- HEADER & TITRES --- */
.registration-header {
    text-align: center;
    padding: 60px 0 40px 0;
}

.registration-header h1 {
    font-family: 'Quattrocento', serif;
    font-size: 3rem;
    color: var(--color-brand);
    margin-bottom: 15px;
    font-weight: 700;
}

/* Style Badge sous le titre */
.inscription-badge-container {
    margin-bottom: 25px;
}

.inscription-badge {
    display: inline-block;
    background-color: #f1f8f4; /* Fond vert très pâle */
    color: var(--color-brand-light);
    font-family: 'Sora', sans-serif;
    font-size: 0.75rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 2px;
    padding: 6px 16px;
    border-radius: 50px; /* Forme pilule/badge */
    border: 1px solid rgba(74, 124, 89, 0.2);
}

.separator-custom {
    width: 40px;
    height: 2px;
    background: var(--color-brand-light);
    margin: 0 auto 25px auto;
    opacity: 0.5;
}


/* --- AJUSTEMENT DES CHAMPS --- */
.form-control {
    max-width: 500px; /* Pour éviter l'étirement excessif sur desktop */
    /* ... reste du style ... */
}
.inscription-badge {
    display: inline-block;
    background-color: rgba(45, 92, 56, 0.08);
    color: var(--color-brand);
    font-family: 'Sora', sans-serif;
    font-size: 0.7rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 2px;
    padding: 8px 20px;
    border-radius: 50px;
    border: 1px solid rgba(45, 92, 56, 0.1);
}

</style>
</head>
<body>

    <header>
        <div class="container">
            <img src="assets/images/logo.avif" id="ninja-logo" alt="Logo du Vallon d'Aïga" style="max-height: 80px;"> 
            <div style="text-align:right;">
                <h2>Se ressourcer au cœur des Pyrénées</h2>
                <nav>
                    <ul>
                        <li><a href="index.html">Accueil</a></li>
                        <li><a href="services.html">Nos services</a></li>
                        <li><a href="ethique.html">Notre éthique</a></li>
                        <li><a href="alentours.html">Autour du centre</a></li>
                        <li><a href="evenements.html">Événements</a></li>
                        <li><a href="kpsens.html">L'association</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <main>
<section style="padding-top: 60px; padding-bottom: 20px;">
        <div class="container">
            <div class="text-block intro-fade-in">
                <h1><?= htmlspecialchars($event['title']) ?></h1>
                <?php if (!empty($event['summary'])): ?>
                    <p><?= htmlspecialchars($event['summary']) ?></p>
                <?php endif; ?>
                <div class="separator-horizontal"></div>
            </div>
        </div>
    </section>

    <section>
        <div class="form-container-limit">
            <div style="text-align: center; margin-bottom: 40px;">
                <span class="inscription-badge">Formulaire d'inscription</span>
            </div>
                
<form action="api/traitement-inscription.php" method="POST">
    <input type="hidden" name="event_id" value="<?= $id ?>">

    <?php foreach ($formConfig as $index => $field): 
        $fieldId = "field_" . $index;
        $isRequired = $field['required'] ?? false;
        $label = htmlspecialchars($field['label']);
    ?>

        <div class="form-section">
            <?php switch ($field['type']):
                
                case 'header': ?>
                    <div class="section-separator">
                        <span><?= $label ?></span>
                    </div>
                    <?php break;

                case 'info': ?>
                    <div class="info-box">
                        <i class="fas fa-circle-info"></i>
                        <span><?= $label ?></span>
                    </div>
                    <?php break;

                case 'open': 
                    $inputType = guessInputType($field['label']);
                    ?>
                    <label class="main-label" for="<?= $fieldId ?>">
                        <?= $label ?> <?= $isRequired ? '<span class="required-star">*</span>' : '' ?>
                    </label>
                    <input 
                        type="<?= $inputType ?>" 
                        id="<?= $fieldId ?>" 
                        name="<?= $fieldId ?>" 
                        class="form-control" 
                        <?= $isRequired ? 'required' : '' ?>
                    >
                    <?php break;

                case 'radio': ?>
                    <label class="main-label">
                        <?= $label ?> <?= $isRequired ? '<span class="required-star">*</span>' : '' ?>
                    </label>
                    <div class="options-grid">
                        <?php foreach (explode(',', $field['options']) as $optIndex => $opt): 
                            $opt = trim($opt); 
                            $optionId = $fieldId . '_opt_' . $optIndex; // ID Unique
                        ?>
                            <label class="custom-option" for="<?= $optionId ?>">
                                <input 
                                    class="visually-hidden" 
                                    type="radio" 
                                    id="<?= $optionId ?>"
                                    name="<?= $fieldId ?>" 
                                    value="<?= htmlspecialchars($opt) ?>" 
                                    <?= $isRequired ? 'required' : '' ?>
                                >
                                <div class="option-card">
                                    <div class="indicator radio-indicator"></div>
                                    <span><?= htmlspecialchars($opt) ?></span>
                                </div>
                            </label>
                        <?php endforeach; ?>
                    </div>
                    <?php break;

                case 'checkbox': ?>
                    <label class="main-label"><?= $label ?></label>
                    <div class="options-grid">
                        <?php foreach (explode(',', $field['options']) as $optIndex => $opt): 
                            $opt = trim($opt);
                            $optionId = $fieldId . '_opt_' . $optIndex; // ID Unique
                        ?>
                            <label class="custom-option" for="<?= $optionId ?>">
                                <input 
                                    class="visually-hidden" 
                                    type="checkbox" 
                                    id="<?= $optionId ?>"
                                    name="<?= $fieldId ?>[]" 
                                    value="<?= htmlspecialchars($opt) ?>"
                                >
                                <div class="option-card">
                                    <div class="indicator"></div>
                                    <span><?= htmlspecialchars($opt) ?></span>
                                </div>
                            </label>
                        <?php endforeach; ?>
                    </div>
                    <?php break;
                    
            endswitch; ?>
        </div>

    <?php endforeach; ?>

    <button type="submit" class="btn-submit">
        <span>Valider mon inscription</span>
        <i class="fas fa-arrow-right"></i>
    </button>
</form>

            </div>
        </section>
    </main>

    <footer>
        <div class="container">
            <div class="footer-column">
                <div class="social-links">
                    <a href="https://www.facebook.com/CentreVallonai/"><i class="fab fa-facebook"></i></a>
                    <a href="https://www.instagram.com/vallon_aiga/"><i class="fab fa-instagram"></i></a>
                </div>
                <div class="contact-item"><i class="fas fa-envelope"></i> contact@vallon-aiga.com</div>
                <div class="contact-item"><i class="fas fa-phone"></i> (+33) 05 32 42 95 10</div>
            </div>
            
            <div class="footer-column">
                <h3 class="access-title">Accès routier</h3>
                <ul class="access-list">
                    <li>Route d'Andorre</li>
                    <li>5mn de Tarascon-sur-Ariège</li>
                </ul>
            </div>
            
            <div class="footer-column cta-column">
                 <a href="adherer.html">
                    <h2 class="cta-title">Devenez sociétaire</h2>
                </a>
            </div>
        </div>
    </footer>

</body>
</html>