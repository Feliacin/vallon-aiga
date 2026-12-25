// Dessins en calques : on ajoute la classe "visible" quand le dessin entre dans l'écran,
// ce qui déclenche l'apparition en trois temps définie dans css/components/_dessins.css.
document.addEventListener('DOMContentLoaded', function () {
    var dessins = document.querySelectorAll('.dessin');

    if (!('IntersectionObserver' in window)) {
        dessins.forEach(function (d) { d.classList.add('visible'); });
        return;
    }

    var observateur = new IntersectionObserver(function (entrees) {
        entrees.forEach(function (entree) {
            if (entree.isIntersecting) {
                entree.target.classList.add('visible');
                observateur.unobserve(entree.target); // une seule fois
            }
        });
    }, { threshold: 0.35 });

    dessins.forEach(function (d) { observateur.observe(d); });
});
