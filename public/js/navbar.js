document.addEventListener('DOMContentLoaded', function () {
    var navbarCollapse = document.getElementById('userNavbarMenu');
    if (!navbarCollapse) {
        return;
    }

    navbarCollapse.querySelectorAll('.nav-link').forEach(function (link) {
        link.addEventListener('click', function () {
            if (window.innerWidth < 992 && typeof bootstrap !== 'undefined') {
                var collapse = bootstrap.Collapse.getInstance(navbarCollapse) || new bootstrap.Collapse(navbarCollapse, { toggle: false });
                collapse.hide();
            }
        });
    });
});