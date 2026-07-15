import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';

window.Alpine = Alpine;
window.Chart = Chart;

Alpine.store('theme', {
    dark: localStorage.getItem('theme') === 'dark'
        || (! ('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches),

    toggle() {
        this.dark = ! this.dark;
        localStorage.setItem('theme', this.dark ? 'dark' : 'light');
        document.documentElement.classList.toggle('dark', this.dark);
    },
});

Alpine.start();

/**
 * Slim top-of-page progress bar shown while navigating between pages
 * or submitting forms, since this app renders full pages server-side.
 */
const pageLoader = document.getElementById('page-loader');

function startPageLoader() {
    if (! pageLoader) return;
    pageLoader.style.opacity = '1';
    pageLoader.style.width = '70%';
}

document.addEventListener('click', (event) => {
    const link = event.target.closest('a[href]');

    if (! link || link.target === '_blank' || event.metaKey || event.ctrlKey) return;
    if (link.hasAttribute('download') || link.getAttribute('href')?.startsWith('#')) return;
    if (link.origin !== window.location.origin) return;

    startPageLoader();
});

document.addEventListener('submit', () => startPageLoader());

window.addEventListener('pageshow', () => {
    if (! pageLoader) return;
    pageLoader.style.width = '100%';
    setTimeout(() => {
        pageLoader.style.opacity = '0';
        pageLoader.style.width = '0%';
    }, 200);
});
