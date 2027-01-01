document.addEventListener('click', event => {
    const toggle = event.target.closest('[data-navbar-toggle]');

    if (!toggle) {
        return;
    }

    const menu = document.getElementById(toggle.dataset.navbarToggle);
    const isOpen = !menu.classList.toggle('hidden');

    toggle.setAttribute('aria-expanded', isOpen);
});
