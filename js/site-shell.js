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
        var routeButtons = Array.prototype.slice.call(document.querySelectorAll('[data-route-stage]'));
        var agency = document.getElementById('ccRouteAgency');
        var title = document.getElementById('ccRouteTitle');
        var copy = document.getElementById('ccRouteCopy');
        var impact = document.getElementById('ccRouteImpact');

        if (!routeButtons.length || !agency || !title || !copy || !impact) {
            return;
        }

        function activate(button) {
            routeButtons.forEach(function (candidate) {
                var active = candidate === button;
                candidate.classList.toggle('is-active', active);
                candidate.setAttribute('aria-pressed', active ? 'true' : 'false');
            });
            agency.textContent = button.dataset.routeAgency;
            title.textContent = button.dataset.routeTitle;
            copy.textContent = button.dataset.routeCopy;
            impact.textContent = button.dataset.routeImpact;
        }

        routeButtons.forEach(function (button, index) {
            button.addEventListener('click', function () {
                activate(button);
            });
            button.addEventListener('focus', function () {
                activate(button);
            });
            button.addEventListener('mouseenter', function () {
                activate(button);
            });
            button.addEventListener('keydown', function (event) {
                if (['ArrowDown', 'ArrowRight', 'ArrowUp', 'ArrowLeft'].indexOf(event.key) === -1) {
                    return;
                }
                event.preventDefault();
                var direction = event.key === 'ArrowDown' || event.key === 'ArrowRight' ? 1 : -1;
                var next = (index + direction + routeButtons.length) % routeButtons.length;
                routeButtons[next].focus();
            });
        });
    }());
}());
