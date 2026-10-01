/* Instant search for Careers, Clients & Projects pages */
(function () {
    'use strict';

    document.querySelectorAll('[data-live-search]').forEach(function (block) {
        var input = block.querySelector('.search-input');
        var cards = block.querySelectorAll('[data-search-item]');
        var empty = block.querySelector('.bp-no-results');
        if (!input || !cards.length) {
            return;
        }

        input.addEventListener('input', function () {
            var val = input.value.trim().toLowerCase();
            var shown = 0;
            cards.forEach(function (card) {
                var match = !val || card.textContent.toLowerCase().indexOf(val) !== -1;
                card.hidden = !match;
                if (match) {
                    shown++;
                }
            });
            if (empty) {
                empty.hidden = shown !== 0;
            }
        });
    });
})();
