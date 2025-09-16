const mobileBtn = document.getElementById('mobile');
const mobileMenu = document.getElementById('list-mobile');

// ouverture/fermeture avec le bouton fa-bars
mobileBtn.addEventListener('click', () => {
    mobileMenu.classList.toggle('hidden');
});

// refermer le menu au clic sur un lien
const links = mobileMenu.querySelectorAll('div');
links.forEach(link => {
    link.addEventListener('click', () => {
        mobileMenu.classList.add('hidden'); // force à cacher
    });
});