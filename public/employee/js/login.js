window.togglePassword = function () {
    const password = document.getElementById('password');
    const icon = document.getElementById('eyeIcon');

    if (!password || !icon) return;

    const isHidden = password.type === 'password';
    password.type = isHidden ? 'text' : 'password';

    icon.classList.toggle('fa-eye', !isHidden);
    icon.classList.toggle('fa-eye-slash', isHidden);
};