document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-close-alert]').forEach(function (button) {
        button.addEventListener('click', function () {
            var alert = button.closest('.alert');
            if (alert) {
                alert.classList.add('d-none');
            }
        });
    });
});