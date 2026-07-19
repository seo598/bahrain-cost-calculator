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
}());
