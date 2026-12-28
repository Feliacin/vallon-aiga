<?php
/* Croquis de fond : petits dessins au trait, dans l'esprit de ceux du bandeau.
   Ils se placent derrière le texte d'une section et se tracent quand on arrive dessus.
   Usage : <?= croquis('soleil', 'croquis-terre taille-md pos-top-left') ?> */

function croquis(string $nom, string $classes = ''): string
{
    static $traits = [
        // Boucles, comme un trait de plume qui s'enroule
        'boucles' => '<path pathLength="1" d="M10 120 C30 60 60 60 50 110 C45 135 25 125 40 95 C55 60 85 60 78 108 C73 133 53 125 68 95 C83 60 113 60 106 108 C101 133 81 125 96 95 C111 60 141 62 134 108 C130 130 112 126 124 98 C140 64 170 70 190 90"/>',
        // Soleil et ses rayons
        'soleil' => '<path pathLength="1" d="M100 70 C118 68 132 84 130 101 C128 118 114 131 98 129 C82 127 69 114 71 97 C73 82 85 71 100 70"/>'
            . '<path pathLength="1" d="M100 52 L101 28"/><path pathLength="1" d="M134 66 L152 48"/><path pathLength="1" d="M148 100 L174 102"/>'
            . '<path pathLength="1" d="M134 134 L150 153"/><path pathLength="1" d="M99 148 L97 174"/><path pathLength="1" d="M66 134 L47 150"/>'
            . '<path pathLength="1" d="M52 99 L27 97"/><path pathLength="1" d="M66 66 L49 47"/>',
        // Branche feuillue
        'branche' => '<path pathLength="1" d="M28 182 C62 150 112 96 176 26"/>'
            . '<path pathLength="1" d="M53 158 C60 137 58 125 50 118 C43 126 43 138 53 158"/>'
            . '<path pathLength="1" d="M71 139 C92 149 105 148 113 141 C105 132 93 131 71 139"/>'
            . '<path pathLength="1" d="M94 115 C100 94 99 82 90 75 C84 83 84 95 94 115"/>'
            . '<path pathLength="1" d="M116 92 C135 100 146 99 154 92 C147 85 135 84 116 92"/>'
            . '<path pathLength="1" d="M143 62 C148 45 146 36 140 30 C134 37 135 47 143 62"/>',
        // Vagues : l'eau
        'vagues' => '<path pathLength="1" d="M12 72 C40 44 68 98 98 70 C126 44 156 96 188 66"/>'
            . '<path pathLength="1" d="M20 104 C46 78 74 130 104 102 C130 78 158 126 182 102"/>'
            . '<path pathLength="1" d="M34 136 C58 114 82 158 108 134 C130 114 150 152 170 136"/>',
        // Étoile dessinée d'un seul geste
        'etoile' => '<path pathLength="1" d="M102 18 C108 40 114 58 120 74 C140 76 160 76 180 80 C164 92 148 102 132 114 C138 134 144 152 148 172 C132 160 116 148 100 134 C84 148 68 160 50 170 C56 150 62 132 68 112 C52 100 36 90 22 78 C42 76 62 76 82 74 C88 56 94 38 102 18"/>',
        // Avion de papier et son sillage, clin d'œil à l'ancien site
        'avion' => '<path pathLength="1" d="M16 172 C52 122 96 152 112 114 C124 84 84 78 88 106 C92 132 132 92 150 58"/>'
            . '<path pathLength="1" d="M150 58 L194 22 L172 74 L164 52 Z"/><path pathLength="1" d="M164 52 L194 22"/>',
        // Fleur : un cœur, six pétales, une tige et sa feuille
        'fleur' => '<path pathLength="1" d="M100 65 C108 65 113 71 113 78 C113 86 107 91 100 91 C92 91 87 85 87 78 C87 71 93 65 100 65"/>'
            . '<path pathLength="1" d="M100 65 C117 54 117 34 100 28 C83 34 83 54 100 65"/>'
            . '<path pathLength="1" d="M111 72 C129 81 147 71 143 53 C130 41 112 51 111 72"/>'
            . '<path pathLength="1" d="M111 84 C112 105 130 115 143 103 C147 85 129 75 111 84"/>'
            . '<path pathLength="1" d="M100 91 C83 102 83 122 100 128 C117 122 117 102 100 91"/>'
            . '<path pathLength="1" d="M89 84 C71 75 53 85 57 103 C70 115 88 105 89 84"/>'
            . '<path pathLength="1" d="M89 72 C88 51 70 41 57 53 C53 71 71 81 89 72"/>'
            . '<path pathLength="1" d="M100 130 C104 150 98 170 92 192"/>'
            . '<path pathLength="1" d="M99 162 C112 148 128 148 138 156 C128 168 112 170 99 162"/>',
        // Montagnes : deux sommets des Pyrénées et leur neige
        'montagne' => '<path pathLength="1" d="M10 162 C30 130 50 96 70 62 C80 76 90 90 100 106 C112 84 124 62 136 40 C154 80 172 120 190 162"/>'
            . '<path pathLength="1" d="M56 86 C61 90 65 94 69 97 C72 92 75 88 78 84 C81 88 84 91 87 94"/>'
            . '<path pathLength="1" d="M121 66 C126 70 130 74 134 78 C137 74 140 70 143 66 C146 70 149 74 152 77"/>',
        // Cœur dessiné d'un seul geste
        'coeur' => '<path pathLength="1" d="M100 166 C42 122 20 82 46 56 C66 36 92 48 100 74 C108 48 136 36 156 56 C180 82 158 122 100 166"/>',
        // Paraphe : un trait de plume avec une boucle, pour souligner un titre
        'paraphe' => ['0 0 240 40', '<path pathLength="1" d="M6 24 C50 14 90 30 112 22 C128 16 126 4 116 8 C106 12 114 30 134 24 C160 16 200 28 234 18"/>'],
        // Brin : une petite tige et trois feuilles, pour clore un texte
        'brin' => ['0 0 120 44', '<path pathLength="1" d="M8 34 C40 32 78 26 112 10"/>'
            . '<path pathLength="1" d="M38 31 C34 20 42 12 52 12 C54 22 48 30 38 31"/>'
            . '<path pathLength="1" d="M62 28 C68 38 80 40 88 34 C84 26 72 22 62 28"/>'
            . '<path pathLength="1" d="M84 20 C82 10 90 4 100 4 C100 14 94 20 84 20"/>'],
    ];

    if (!isset($traits[$nom])) return '';

    // Un dessin est carré par défaut ; ceux qui ont un autre format le précisent
    [$cadre, $trace] = is_array($traits[$nom]) ? $traits[$nom] : ['0 0 200 200', $traits[$nom]];

    // Le dessin est porté par un <span> : la bibliothèque d'animation ne sait pas situer un <svg> dans la page
    return '<span class="croquis ' . htmlspecialchars($classes, ENT_QUOTES) . '" data-aos="croquis" aria-hidden="true">'
        . '<svg viewBox="' . $cadre . '" focusable="false">' . $trace . '</svg></span>';
}
