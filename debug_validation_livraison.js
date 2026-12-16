// Script de débogage pour identifier la validation bloquante
console.log('=== DÉBOGAGE VALIDATION LIVRAISON ===');

// Vérifier si la fonction saveLivraisonBons existe
if (typeof saveLivraisonBons === 'function') {
    console.log('✅ Fonction saveLivraisonBons trouvée');
} else {
    console.log('❌ Fonction saveLivraisonBons NON trouvée');
}

// Vérifier les variables globales
console.log('Variables globales disponibles:', Object.keys(window).filter(key => key.includes('save') || key.includes('Livraison') || key.includes('Bons')));

// Intercepter les appels AJAX pour voir les réponses du serveur
const originalFetch = window.fetch;
window.fetch = function(...args) {
    console.log('🔍 Appel fetch intercepté:', args);
    return originalFetch.apply(this, args).then(response => {
        console.log('📥 Réponse fetch reçue:', response);
        return response;
    });
};

// Intercepter jQuery AJAX si disponible
if (typeof $ !== 'undefined' && $.ajax) {
    const originalAjax = $.ajax;
    $.ajax = function(...args) {
        console.log('🔍 Appel AJAX jQuery intercepté:', args);
        return originalAjax.apply(this, args).then(response => {
            console.log('📥 Réponse AJAX jQuery reçue:', response);
            return response;
        });
    };
}

// Vérifier les événements sur le bouton d'enregistrement
document.addEventListener('DOMContentLoaded', function() {
    const boutonEnregistrer = document.querySelector('button[onclick*="saveLivraisonBons"]');
    if (boutonEnregistrer) {
        console.log('✅ Bouton enregistrer trouvé:', boutonEnregistrer);
        boutonEnregistrer.addEventListener('click', function(e) {
            console.log('🖱️ Clic sur bouton enregistrer intercepté');
        });
    } else {
        console.log('❌ Bouton enregistrer NON trouvé');
    }
});

// Vérifier les validations dans le DOM
function verifierValidations() {
    console.log('🔍 Recherche de validations dans le DOM...');

    // Chercher les messages d'erreur
    const messagesErreur = document.querySelectorAll('[id*="message"], [id*="error"], [class*="error"]');
    console.log('Messages d\'erreur trouvés:', messagesErreur);

    // Chercher les validations JavaScript
    const scripts = document.querySelectorAll('script');
    scripts.forEach((script, index) => {
        if (script.textContent.includes('supérieure') || script.textContent.includes('qteRestant')) {
            console.log(`📜 Script ${index} contient des validations:`, script.textContent);
        }
    });
}

// Exécuter la vérification après chargement
setTimeout(verifierValidations, 2000);

console.log('=== FIN DÉBOGAGE ===');
