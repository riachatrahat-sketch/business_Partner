/* Home: gentle mouse parallax on the hero board and glow */
(function () {
    'use strict';

    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }
    if (window.matchMedia && !window.matchMedia('(pointer: fine)').matches) {
        return;
    }

    var hero = document.querySelector('.home-hero');
    var board = document.querySelector('.hero-visual .board');
    var glow = document.querySelector('.hero-glow');
    if (!hero || !board) {
        return;
    }

    var raf = null;
    var tx = 0;
    var ty = 0;

    hero.addEventListener('mousemove', function (e) {
        var r = hero.getBoundingClientRect();
        tx = (e.clientX - r.left) / r.width - 0.5;
        ty = (e.clientY - r.top) / r.height - 0.5;
        if (!raf) {
            raf = requestAnimationFrame(apply);
        }
    });

    hero.addEventListener('mouseleave', function () {
        tx = 0;
        ty = 0;
        if (!raf) {
            raf = requestAnimationFrame(apply);
        }
    });

    function apply() {
        raf = null;
        if (board.closest('.hero-visual').classList.contains('is-in')) {
            board.style.transform = 'rotateX(' + (-ty * 4).toFixed(2) + 'deg) rotateY(' + (tx * 5).toFixed(2) + 'deg)';
        }
        if (glow) {
            glow.style.translate = (tx * 40).toFixed(1) + 'px ' + (ty * 20).toFixed(1) + 'px';
        }
    }
})();
