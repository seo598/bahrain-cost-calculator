(function () {
    'use strict';

    document.querySelectorAll('.faq-question').forEach(function (button) {
        button.addEventListener('click', function () {
            var item = button.closest('.faq-item');
            var expanded = button.getAttribute('aria-expanded') === 'true';

            button.setAttribute('aria-expanded', expanded ? 'false' : 'true');
            item.classList.toggle('active', !expanded);
        });
    });

    (function () {
        var consoleCard = document.querySelector('.cc-hero-proof');
        var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (!consoleCard || reduced || !window.PointerEvent) {
            return;
        }
        consoleCard.addEventListener('pointermove', function (event) {
            var rect = consoleCard.getBoundingClientRect();
            var x = ((event.clientX - rect.left) / rect.width) - .5;
            var y = ((event.clientY - rect.top) / rect.height) - .5;
            consoleCard.style.setProperty('--console-x', (x * 7).toFixed(2) + 'px');
            consoleCard.style.setProperty('--console-y', (y * 7).toFixed(2) + 'px');
        });
        consoleCard.addEventListener('pointerleave', function () {
            consoleCard.style.setProperty('--console-x', '0px');
            consoleCard.style.setProperty('--console-y', '0px');
        });
    }());
}());
