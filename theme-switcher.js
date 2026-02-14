const toggleBtn = document.getElementById('theme-toggle');
const themeIcon = document.getElementById('theme-icon');
const themeText = document.getElementById('theme-text');
const htmlElem = document.documentElement;

function updateUI(isDark) {
    if (isDark) {
        htmlElem.setAttribute('data-theme', 'dark');
        if(themeIcon) themeIcon.classList.replace('bi-moon-stars', 'bi-sun');
        if(themeText) themeText.innerText = "Light Mode";
        if(toggleBtn) toggleBtn.classList.replace('btn-outline-primary', 'btn-outline-warning');
    } else {
        htmlElem.removeAttribute('data-theme');
        if(themeIcon) themeIcon.classList.replace('bi-sun', 'bi-moon-stars');
        if(themeText) themeText.innerText = "Dark Mode";
        if(toggleBtn) toggleBtn.classList.replace('btn-outline-warning', 'btn-outline-primary');
    }
}

// Inisialisasi awal berdasarkan penyimpanan browser
const savedTheme = localStorage.getItem('theme') || 'light';
updateUI(savedTheme === 'dark');

// Logika saat tombol diklik
if(toggleBtn) {
    toggleBtn.addEventListener('click', () => {
        const isDark = htmlElem.getAttribute('data-theme') === 'dark';
        const newTheme = isDark ? 'light' : 'dark';
        localStorage.setItem('theme', newTheme);
        updateUI(newTheme === 'dark');
    });
}