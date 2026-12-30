// Page index : On récupère la navigation de l'index. Sur les autres pages, elle n'existe pas.
const indexNav = document.querySelector('.index-page-nav');


if (indexNav) {
    // Le bouton burger est dans le même conteneur d'en-tête que le logo.
    const menuButton = indexNav.parentElement.querySelector('.menu-button');
    const navList = indexNav.querySelector('#index-page-nav-list');

    //Page index : on vérifie que le bouton et la liste sont présents avant d'utiliser JavaScript.
    if (menuButton && navList) {
        // Cette classe indique au CSS que le menu interactif est prêt.
        // Sur mobile, elle permet d'afficher le bouton et de masquer la liste au départ.
        indexNav.classList.add('menu-toggle-ready');

        // Page index : quand on clique, la classe "open" ouvre ou ferme la liste.
        menuButton.addEventListener('click', () => {
            const isOpen = navList.classList.toggle('open');

            // Le nom accessible et aria-expanded indiquent si le menu est ouvert.
            // On évite de remplacer le contenu du bouton pour conserver les trois barres.
            menuButton.setAttribute('aria-label', isOpen ? 'Fermer le menu' : 'Ouvrir le menu');
            menuButton.setAttribute('aria-expanded', String(isOpen));
        });

        // Sur la page d'accueil, fermer le menu de navigation après un clic sur un lien.
        navList.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                navList.classList.remove('open');
                menuButton.setAttribute('aria-label', 'Ouvrir le menu');
                menuButton.setAttribute('aria-expanded', 'false');
            });
        });
    }
}

// Met à jour le signe interne sans remplacer le cercle qui porte son style.
function updateAccordionIcon(button, isOpen) {
    const icon = button.querySelector('.accordion-icon');
    const iconSymbol = icon && icon.querySelector('.icon-symbol');
    if (icon && iconSymbol) {
        iconSymbol.textContent = isOpen ? '−' : '+';
        icon.classList.toggle('is-minus', isOpen);
    }
}

// Page carte : Pour afficher le menu du plat du jour
const platButton = document.querySelector(
    '.menu-accordion-button[aria-controls="panel-plats"]');
    const platPanel = document.getElementById('panel-plats');
    if (platButton && platPanel) {
        platButton.addEventListener('click', () => {
            const estOuvert = platButton.getAttribute('aria-expanded') === 'true';
            platPanel.hidden = estOuvert;
            platButton.setAttribute('aria-expanded', String(!estOuvert));
            updateAccordionIcon(platButton, !estOuvert);
        });
    }

    // Page carte : Pour afficher les autres menus avec data-category
const categoryButtons = document.querySelectorAll('.menu-accordion-button[data-category]');
const menuItems = document.querySelectorAll('#menu .menu-item');
categoryButtons.forEach((button) => {
    button.addEventListener('click', () => {
        const category = button.dataset.category;
        const isOpen = Array.from(menuItems).some((item) => item.dataset.category === category && !item.hidden);
        menuItems.forEach((item) => {
            item.hidden = isOpen || item.dataset.category !== category;
            
        });

        updateAccordionIcon(button, !isOpen);
    });

});

// Page carte : Pour afficher la boisson jus de fruit 
const juiceButton = document.querySelector(
    '.drink-accordion-button[aria-controls="panel-drinks"]');
    const juicePanel = document.getElementById('panel-drinks');
    if(juiceButton && juicePanel) {
        juiceButton.addEventListener('click', () => {
            const isExpanded = juiceButton.getAttribute('aria-expanded') === 'true';
            juicePanel.hidden = isExpanded;
            juiceButton.setAttribute('aria-expanded', String(!isExpanded));
            updateAccordionIcon(juiceButton, !isExpanded);
        });

    }
// Page carte : Pour affiche les boissons portant le data-category1 
const categoryButtons1 = document.querySelectorAll('.drink-accordion-button[data-category1]');
const drinkItems = document.querySelectorAll('#drinks .drink-item');
categoryButtons1.forEach((button) => {
    button.addEventListener('click', () => {
        const category1 = button.dataset.category1;
        const isOpen = Array.from(drinkItems).some((item) => item.dataset.category1 === category1 && !item.hidden);
        drinkItems.forEach((item) => {
            item.hidden = isOpen || item.dataset.category1 !== category1;
        });
        updateAccordionIcon(button, !isOpen);
    });

});

// Page carte : Pour afficher les Desserts 
const dessertButton = document.querySelector(
    '.dessert-accordion-button[aria-controls="panel-desserts"]');
    const dessertPanel = document.getElementById('panel-desserts');
    if(dessertButton && dessertPanel) {
        dessertButton.addEventListener('click', () => {
            const isExpanded = dessertButton.getAttribute('aria-expanded') === 'true';
            dessertPanel.hidden = isExpanded;
            dessertButton.setAttribute('aria-expanded', String(!isExpanded));
            updateAccordionIcon(dessertButton, !isExpanded);
        });
    }
//Page carte : Pour affiche les Tarte et Creme glacée  portant le data-category2 
const categoryButtons2 = document.querySelectorAll('.dessert-accordion-button[data-category2]');
const dessertItems = document.querySelectorAll('#desserts .dessert-item');
categoryButtons2.forEach((button) => {
    button.addEventListener('click', () => {
        const category2 = button.dataset.category2;
        const isOpen = Array.from(dessertItems).some((item) => item.dataset.category2 === category2 && !item.hidden);
        dessertItems.forEach((item) => {
            item.hidden = isOpen || item.dataset.category2 !== category2;
        });
        updateAccordionIcon(button, !isOpen);
    });

});

//Page carte : Pour afficher les Suppléments 
const supplementButton = document.querySelector(
    '.supplement-accordion-button[aria-controls="panel-supplements"]');
    const supplementPanel = document.getElementById('panel-supplements');
    if(supplementButton && supplementPanel) {
        supplementButton.addEventListener('click', () => {
            const isExpanded = supplementButton.getAttribute('aria-expanded') === 'true';
            supplementPanel.hidden = isExpanded;
            supplementButton.setAttribute('aria-expanded', String(!isExpanded));
            updateAccordionIcon(supplementButton, !isExpanded);
        });
    }
//Page carte : Pour affiche les Suppléments portant le data-category3 
const categoryButtons3 = document.querySelectorAll('.supplement-accordion-button[data-category3]');
const supplementItems = document.querySelectorAll('#supplements .supplement-item');
categoryButtons3.forEach((button) => {
    button.addEventListener('click', () => {
        const category3 = button.dataset.category3;
        const isOpen = Array.from(supplementItems).some((item) => item.dataset.category3 === category3 && !item.hidden);
        supplementItems.forEach((item) => {
            item.hidden = isOpen || item.dataset.category3 !== category3;
        });
        
        updateAccordionIcon(button, !isOpen);
           
    });

});
//Page livraison : activer le formulaire de livraison
const livraisonForm = document.getElementById('livraison-form');
if (livraisonForm) {
    livraisonForm.addEventListener('submit', (e) => {
        e.preventDefault();
        
    // Pour recuperer les données du formulaire
        const formData = new FormData(livraisonForm);
    // Lire les valeurs du formulaire pour les afficher dans la console.
        console.log('Adresse;', formData.get('adresse'));
        console.log('Nom:', formData.get('nom'));
        console.log('E-mail:', formData.get('mail'));
        console.log('Téléphone:', formData.get('telephone'));
        console.log('Commande:', formData.get('commande'));
       //Afficher le message de confirmation
       alert('Votre demande de livraison a bien été prise en compte !');
       
        console.log('Formulaire de livraison validé !');
    });
}
      
const password = document.querySelector("#password-register");
const afficherPassword = document.querySelector("#afficherPassword");

if (password && afficherPassword) {
    const synchroniserAffichage = () => {
        password.type = afficherPassword.checked ? "text" : "password";
    };

    synchroniserAffichage();
    afficherPassword.addEventListener("change", synchroniserAffichage);
}