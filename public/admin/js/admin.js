(function () {
  const dropdown = document.querySelector('[data-admin-dropdown]');
  const btn = document.querySelector('[data-admin-dropdown-btn]');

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

  // Logout confirm
  const logoutForm = document.querySelector('[data-logout-form]');
  if (logoutForm) {
    logoutForm.addEventListener('submit', function (e) {
      const ok = confirm('Are you sure you want to logout?');
      if (!ok) e.preventDefault();
    });
  }
})();


