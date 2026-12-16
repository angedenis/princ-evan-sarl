#!/bin/bash

echo "=========================================="
echo "Configuration du Système SMS par Service"
echo "=========================================="
echo ""

# Couleurs
GREEN='\033[0;32m'
BLUE='\033[0;34m'
RED='\033[0;31m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Fonction pour afficher un message de succès
success() {
    echo -e "${GREEN}✓ $1${NC}"
}

# Fonction pour afficher un message d'information
info() {
    echo -e "${BLUE}ℹ $1${NC}"
}

# Fonction pour afficher un message d'erreur
error() {
    echo -e "${RED}✗ $1${NC}"
}

# Fonction pour afficher un message d'avertissement
warning() {
    echo -e "${YELLOW}⚠ $1${NC}"
}

# Vérifier que nous sommes dans le bon répertoire
if [ ! -f "artisan" ]; then
    error "Fichier artisan non trouvé. Êtes-vous dans le répertoire racine du projet Laravel ?"
    exit 1
fi

success "Répertoire Laravel détecté"

# Étape 1: Exécuter les migrations
echo ""
info "Étape 1/5 : Exécution des migrations..."
php artisan migrate --force
if [ $? -eq 0 ]; then
    success "Migrations exécutées avec succès"
else
    error "Erreur lors de l'exécution des migrations"
    exit 1
fi

# Étape 2: Vérifier les tables
echo ""
info "Étape 2/5 : Vérification des tables..."
COUNT_COMPTE=$(php artisan tinker --execute="echo DB::table('compte_sms')->count();")
COUNT_SERVICE=$(php artisan tinker --execute="echo DB::table('service_envoi_sms')->count();")

if [ "$COUNT_COMPTE" -gt 0 ]; then
    success "Table compte_sms : $COUNT_COMPTE distributeur(s) trouvé(s)"
else
    warning "Table compte_sms : Aucun distributeur trouvé"
    warning "Ajoutez au moins un distributeur avant d'utiliser le système"
fi

if [ "$COUNT_SERVICE" -gt 0 ]; then
    success "Table service_envoi_sms : $COUNT_SERVICE service(s) créé(s)"
else
    warning "Table service_envoi_sms : Aucun service trouvé"
fi

# Étape 3: Vider le cache
echo ""
info "Étape 3/5 : Vidage du cache..."
php artisan cache:clear
success "Cache vidé"

# Étape 4: Optimiser l'application
echo ""
info "Étape 4/5 : Optimisation de l'application..."
php artisan config:cache
php artisan route:cache
success "Application optimisée"

# Étape 5: Afficher le résumé
echo ""
info "Étape 5/5 : Résumé de la configuration"
echo ""
echo "┌─────────────────────────────────────────┐"
echo "│         Configuration Terminée          │"
echo "└─────────────────────────────────────────┘"
echo ""

# Afficher les distributeurs disponibles
info "Distributeurs SMS disponibles :"
php artisan tinker --execute="
\$comptes = DB::table('compte_sms')->select('id', 'libelle', 'idsender')->get();
foreach (\$comptes as \$compte) {
    echo \"  • ID: {\$compte->id} | {\$compte->libelle} | Sender: {\$compte->idsender}\n\";
}
"

echo ""

# Afficher les services configurés
info "Services SMS configurés :"
php artisan tinker --execute="
\$services = DB::table('service_envoi_sms as s')
    ->join('compte_sms as c', 's.idcompte', '=', 'c.id')
    ->select('s.nom_service', 'c.libelle')
    ->get();
foreach (\$services as \$service) {
    echo \"  • {\$service->nom_service} → {\$service->libelle}\n\";
}
"

echo ""
echo "┌─────────────────────────────────────────┐"
echo "│          Prochaines Étapes              │"
echo "└─────────────────────────────────────────┘"
echo ""
echo "1. Tester l'envoi d'un SMS :"
echo "   ${BLUE}php artisan tinker${NC}"
echo "   ${BLUE}envoyer_sms_par_service('prise_en_charge', '0707696592', 'Test');${NC}"
echo ""
echo "2. Voir la documentation complète :"
echo "   ${BLUE}cat SYSTEME_SMS_PAR_SERVICE.md${NC}"
echo ""
echo "3. Consulter les logs en temps réel :"
echo "   ${BLUE}tail -f storage/logs/laravel.log | grep 'Envoi SMS'${NC}"
echo ""
echo "4. Accéder à l'API :"
echo "   ${BLUE}curl http://localhost/service-sms/list${NC}"
echo ""

success "Configuration terminée avec succès !"
echo ""
