document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-dismiss-target]').forEach(function (button) {
        button.addEventListener('click', function () {
            var selector = button.getAttribute('data-dismiss-target');
            var target = selector ? document.querySelector(selector) : button.closest('.alert');
            if (target) {
                target.classList.add('d-none');
            }
        });
    });

    document.querySelectorAll('[data-scroll-target]').forEach(function (button) {
        button.addEventListener('click', function () {
            var selector = button.getAttribute('data-scroll-target');
            var target = selector ? document.querySelector(selector) : null;
            if (target) {
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });
});