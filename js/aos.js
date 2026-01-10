AOS.init({
    duration: 1000,        // Plus lent (1s) pour plus de douceur
    easing: 'ease-out-cubic', // Arrivée très fluide, pas robotique
    once: true,            // Ne se joue qu'une seule fois
    offset: 120,  /* L'animation attend que l'élément soit bien entré (120px) dans l'écran */
});