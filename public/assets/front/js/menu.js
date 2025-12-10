const menuBtn = document.getElementById('menu-btn');
const menu = document.querySelector('.nav-links');
const overlay = document.getElementById("overlays");

    menuBtn.addEventListener('click', () => {
        menu.classList.toggle('active'); 
        overlay.style.display = menu.classList.contains('active') ? "block" : "none";
        if (menu.classList.contains("active")) {
            menu.style.overflowY = "scroll"; // Active le défilement du menu
        } else {
            menu.style.overflowY = "auto"; // Ou "hidden" si tu veux désactiver le défilement
        }
    });

// JavaScript pour gérer l'ouverture et la fermeture du sous-menu

    window.onscroll = () => {
        if (menu) {
            menu.classList.remove('active');
            overlay.style.display = "none";
        }
    
        
    }