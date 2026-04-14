document.addEventListener('DOMContentLoaded', function () {
    var greeting = document.getElementById('dashboardGreeting');
    var clock = document.getElementById('dashboardClock');

    function updateTime() {
        var now = new Date();
        var hours = now.getHours();
        var period = hours < 12 ? 'Good morning' : (hours < 18 ? 'Good afternoon' : 'Good evening');
        if (greeting) {
            var username = greeting.getAttribute('data-username') || 'User';
            greeting.textContent = period + ', ' + username;
        }
        if (clock) {
            clock.textContent = now.toLocaleString([], {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            });
        }
    }

    updateTime();
    window.setInterval(updateTime, 1000);
});