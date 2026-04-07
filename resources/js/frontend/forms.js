const toggles = document.querySelectorAll('.login__password-toggle');
toggles.forEach(toggle => {
    const icon = toggle.querySelector('i');

    toggle.addEventListener('click', () => {
        const input = toggle.parentElement.querySelector('input');

        if (icon.classList.contains('icon-Visible')) {
            icon.classList.replace('icon-Visible', 'icon-Invisible');
            input.type = 'text';
        } else {
            icon.classList.replace('icon-Invisible', 'icon-Visible');
            input.type = 'password';
        }
    });
});
