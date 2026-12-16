// Script pour modifier le JavaScript afin d'utiliser la version optimisée
// À exécuter dans la console du navigateur ou à intégrer dans le code

// Modification de la fonction verification_bon_pharmacie dans le fichier dashboard_scripts_du_dashboard_3.js

// Remplacer la ligne :
// var url = $("#action_verification_bon_pharmacie").val();

// Par :
var url = "verification_bon_pharmacie_optimise";

// Ou modifier le fichier resources/views/components/js.blade.php :
// Remplacer :
// <input type="hidden" id="action_verification_bon_pharmacie" value="{{('verification_bon_pharmacie')}}">

// Par :
// <input type="hidden" id="action_verification_bon_pharmacie" value="{{('verification_bon_pharmacie_optimise')}}">

// Alternative : Modifier directement dans le JavaScript
function updateJavaScriptForOptimizedVersion() {
    // Trouver tous les éléments qui utilisent l'ancienne route
    const elements = document.querySelectorAll('[id*="verification_bon_pharmacie"]');

    elements.forEach(element => {
        if (element.value === 'verification_bon_pharmacie') {
            element.value = 'verification_bon_pharmacie_optimise';
        }
    });

    // Modifier aussi les URLs hardcodées dans le JavaScript
    const scripts = document.querySelectorAll('script');
    scripts.forEach(script => {
        if (script.textContent.includes('verification_bon_pharmacie')) {
            script.textContent = script.textContent.replace(
                /verification_bon_pharmacie/g,
                'verification_bon_pharmacie_optimise'
            );
        }
    });
}

// Exécuter la fonction
updateJavaScriptForOptimizedVersion();

console.log('JavaScript mis à jour pour utiliser la version optimisée');
