(function () {
    const dropdown = document.querySelector('[data-employee-dropdown]');
    const btn = document.querySelector('[data-employee-dropdown-btn]');

    if (btn && dropdown) {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            dropdown.classList.toggle('open');
        });

        document.addEventListener('click', function (e) {
            if (!dropdown.contains(e.target) && !btn.contains(e.target)) {
                dropdown.classList.remove('open');
            }
        });
    }

    const logoutForm = document.querySelector('[data-logout-form]');
    if (logoutForm) {
        logoutForm.addEventListener('submit', function (e) {
            if (!confirm('Are you sure you want to logout?')) {
                e.preventDefault();
            }
        });
    }
})();