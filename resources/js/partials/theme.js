// Light/dark toggle. The initial class is set inline in the layout <head> to avoid a flash;
// this only handles the navbar button and follows the OS while no explicit choice is saved.
const root = document.documentElement;
const media = window.matchMedia('(prefers-color-scheme: dark)');

function savedTheme()
{
    try {
        return localStorage.getItem('theme');
    } catch (e) {
        return null;
    }
}

document.addEventListener('click', event => {
    if (!event.target.closest('[data-theme-toggle]')) {
        return;
    }

    const dark = !root.classList.contains('dark');
    root.classList.toggle('dark', dark);

    try {
        localStorage.setItem('theme', dark ? 'dark' : 'light');
    } catch (e) {
        // Storage unavailable (private mode); the choice lasts for this page only.
    }
});

media.addEventListener('change', event => {
    if (!savedTheme()) {
        root.classList.toggle('dark', event.matches);
    }
});
