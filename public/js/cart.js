document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-cart-quantity-form]').forEach(function (form) {
        var input = form.querySelector('input[name="quantity"]');
        if (!input) {
            return;
        }
        input.addEventListener('change', function () {
            if (parseInt(input.value, 10) < 0 || Number.isNaN(parseInt(input.value, 10))) {
                input.value = 0;
            }
        });
    });
});