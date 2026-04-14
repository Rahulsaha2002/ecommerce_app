document.addEventListener('DOMContentLoaded', function () {
    var search = document.getElementById('orderSearch');
    var filters = document.querySelectorAll('[data-order-filter]');
    var cards = document.querySelectorAll('[data-order-card]');
    var activeFilter = 'all';

    function refresh() {
        var query = ((search && search.value) || '').trim().toLowerCase();
        cards.forEach(function (card) {
            var byId = (card.dataset.id || '').includes(query);
            var byStatus = activeFilter === 'all' || card.dataset.status === activeFilter;
            card.classList.toggle('d-none', !(byId && byStatus));
        });
    }

    if (search) {
        search.addEventListener('input', refresh);
    }

    filters.forEach(function (button) {
        button.addEventListener('click', function () {
            filters.forEach(function (item) { item.classList.remove('active'); });
            button.classList.add('active');
            activeFilter = button.dataset.orderFilter || 'all';
            refresh();
        });
    });
});