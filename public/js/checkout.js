document.addEventListener('DOMContentLoaded', function () {
    var form = document.querySelector('[data-checkout-form]');
    if (!form) {
        return;
    }

    form.addEventListener('submit', function () {
        var submitButton = form.querySelector('button[type="submit"]');
        if (submitButton) {
            submitButton.disabled = true;
            submitButton.textContent = 'Placing Order...';
        }
    });
});