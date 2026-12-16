#!/bin/bash

# Script de déploiement des optimisations verification_bon_pharmacie
# Usage: ./deploy_optimization.sh

echo "=== Déploiement des optimisations verification_bon_pharmacie ==="

# Couleurs pour les messages
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Fonction pour afficher les messages
print_status() {
    echo -e "${GREEN}[INFO]${NC} $1"
}

print_warning() {
    echo -e "${YELLOW}[WARNING]${NC} $1"
}

print_error() {
    echo -e "${RED}[ERROR]${NC} $1"
}

# Vérifier que nous sommes dans le bon répertoire
if [ ! -f "artisan" ]; then
    print_error "Ce script doit être exécuté depuis la racine du projet Laravel"
    exit 1
fi

print_status "Début du déploiement des optimisations..."

# 1. Sauvegarder la base de données
print_status "Sauvegarde de la base de données..."
if command -v mysqldump &> /dev/null; then
    # Récupérer les informations de connexion depuis le fichier .env
    DB_HOST=$(grep DB_HOST .env | cut -d '=' -f2)
    DB_DATABASE=$(grep DB_DATABASE .env | cut -d '=' -f2)
    DB_USERNAME=$(grep DB_USERNAME .env | cut -d '=' -f2)
    DB_PASSWORD=$(grep DB_PASSWORD .env | cut -d '=' -f2)

    BACKUP_FILE="backup_$(date +%Y%m%d_%H%M%S).sql"
    mysqldump -h "$DB_HOST" -u "$DB_USERNAME" -p"$DB_PASSWORD" "$DB_DATABASE" > "$BACKUP_FILE"
    print_status "Sauvegarde créée: $BACKUP_FILE"
else
    print_warning "mysqldump non trouvé, sauvegarde manuelle recommandée"
fi

# 2. Appliquer les migrations
print_status "Application des migrations d'optimisation..."
if php artisan migrate --path=database/migrations/2024_01_01_000000_optimize_pharmacy_queries.php; then
    print_status "Migrations appliquées avec succès"
else
    print_error "Erreur lors de l'application des migrations"
    exit 1
fi

# 3. Vider le cache
print_status "Vidage du cache..."
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
print_status "Cache vidé"

# 4. Tester les performances
print_status "Test des performances..."
if php test_performance_verification_bon.php; then
    print_status "Test de performance terminé"
else
    print_warning "Test de performance échoué, vérification manuelle recommandée"
fi

# 5. Vérifier que les nouvelles routes fonctionnent
print_status "Vérification des nouvelles routes..."
if php artisan route:list | grep -q "verification_bon_pharmacie_optimise"; then
    print_status "Nouvelle route détectée"
else
    print_error "Nouvelle route non trouvée"
    exit 1
fi

# 6. Créer un fichier de configuration pour basculer entre les versions
cat > config/pharmacy_optimization.php << 'EOF'
<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Configuration pour l'optimisation de verification_bon_pharmacie
    |--------------------------------------------------------------------------
    |
    | Ce fichier permet de basculer entre l'ancienne et la nouvelle version
    | de la fonction verification_bon_pharmacie
    |
    */

    'use_optimized_version' => env('USE_OPTIMIZED_PHARMACY_VERSION', false),

    'fallback_to_original' => env('PHARMACY_FALLBACK_TO_ORIGINAL', true),

    'performance_monitoring' => env('PHARMACY_PERFORMANCE_MONITORING', true),
];
EOF

print_status "Fichier de configuration créé"

# 7. Instructions pour l'activation
echo ""
echo "=== Instructions pour activer la version optimisée ==="
echo ""
echo "1. Ajouter dans votre fichier .env :"
echo "   USE_OPTIMIZED_PHARMACY_VERSION=true"
echo ""
echo "2. Modifier le fichier resources/views/components/js.blade.php :"
echo "   Remplacer 'verification_bon_pharmacie' par 'verification_bon_pharmacie_optimise'"
echo ""
echo "3. Tester en production avec un petit volume de trafic"
echo ""
echo "4. Surveiller les performances et les logs d'erreur"
echo ""
echo "5. En cas de problème, revenir à l'ancienne version en mettant :"
echo "   USE_OPTIMIZED_PHARMACY_VERSION=false"
echo ""

# 8. Créer un script de rollback
cat > rollback_optimization.sh << 'EOF'
#!/bin/bash

echo "=== Rollback des optimisations verification_bon_pharmacie ==="

# Restaurer l'ancienne route
sed -i 's/verification_bon_pharmacie_optimise/verification_bon_pharmacie/g' resources/views/components/js.blade.php

# Vider le cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

echo "Rollback terminé. L'ancienne version est maintenant active."
EOF

chmod +x rollback_optimization.sh
print_status "Script de rollback créé: rollback_optimization.sh"

print_status "Déploiement terminé avec succès!"
echo ""
echo "=== Prochaines étapes ==="
echo "1. Tester la nouvelle version en environnement de développement"
echo "2. Activer progressivement en production"
echo "3. Surveiller les performances"
echo "4. En cas de problème, utiliser: ./rollback_optimization.sh"
