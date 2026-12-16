# Configuration du Système SMS par Service
# Script PowerShell pour Windows

Write-Host "==========================================" -ForegroundColor Cyan
Write-Host "Configuration du Système SMS par Service" -ForegroundColor Cyan
Write-Host "==========================================" -ForegroundColor Cyan
Write-Host ""

# Fonction pour afficher un message de succès
function Show-Success {
    param($Message)
    Write-Host "✓ $Message" -ForegroundColor Green
}

# Fonction pour afficher un message d'information
function Show-Info {
    param($Message)
    Write-Host "ℹ $Message" -ForegroundColor Blue
}

# Fonction pour afficher un message d'erreur
function Show-Error {
    param($Message)
    Write-Host "✗ $Message" -ForegroundColor Red
}

# Fonction pour afficher un message d'avertissement
function Show-Warning {
    param($Message)
    Write-Host "⚠ $Message" -ForegroundColor Yellow
}

# Vérifier que nous sommes dans le bon répertoire
if (-Not (Test-Path "artisan")) {
    Show-Error "Fichier artisan non trouvé. Êtes-vous dans le répertoire racine du projet Laravel ?"
    exit 1
}

Show-Success "Répertoire Laravel détecté"

# Étape 1: Exécuter les migrations
Write-Host ""
Show-Info "Étape 1/5 : Exécution des migrations..."
php artisan migrate --force
if ($LASTEXITCODE -eq 0) {
    Show-Success "Migrations exécutées avec succès"
} else {
    Show-Error "Erreur lors de l'exécution des migrations"
    exit 1
}

# Étape 2: Vérifier les tables
Write-Host ""
Show-Info "Étape 2/5 : Vérification des tables..."

$countCompte = php artisan tinker --execute="echo DB::table('compte_sms')->count();"
$countService = php artisan tinker --execute="echo DB::table('service_envoi_sms')->count();"

if ([int]$countCompte -gt 0) {
    Show-Success "Table compte_sms : $countCompte distributeur(s) trouvé(s)"
} else {
    Show-Warning "Table compte_sms : Aucun distributeur trouvé"
    Show-Warning "Ajoutez au moins un distributeur avant d'utiliser le système"
}

if ([int]$countService -gt 0) {
    Show-Success "Table service_envoi_sms : $countService service(s) créé(s)"
} else {
    Show-Warning "Table service_envoi_sms : Aucun service trouvé"
}

# Étape 3: Vider le cache
Write-Host ""
Show-Info "Étape 3/5 : Vidage du cache..."
php artisan cache:clear
Show-Success "Cache vidé"

# Étape 4: Optimiser l'application
Write-Host ""
Show-Info "Étape 4/5 : Optimisation de l'application..."
php artisan config:cache
php artisan route:cache
Show-Success "Application optimisée"

# Étape 5: Afficher le résumé
Write-Host ""
Show-Info "Étape 5/5 : Résumé de la configuration"
Write-Host ""
Write-Host "┌─────────────────────────────────────────┐" -ForegroundColor Cyan
Write-Host "│         Configuration Terminée          │" -ForegroundColor Cyan
Write-Host "└─────────────────────────────────────────┘" -ForegroundColor Cyan
Write-Host ""

# Afficher les distributeurs disponibles
Show-Info "Distributeurs SMS disponibles :"
php artisan tinker --execute="`$comptes = DB::table('compte_sms')->select('id', 'libelle', 'idsender')->get(); foreach (`$comptes as `$compte) { echo \"  • ID: {`$compte->id} | {`$compte->libelle} | Sender: {`$compte->idsender}\n\"; }"

Write-Host ""

# Afficher les services configurés
Show-Info "Services SMS configurés :"
php artisan tinker --execute="`$services = DB::table('service_envoi_sms as s')->join('compte_sms as c', 's.idcompte', '=', 'c.id')->select('s.nom_service', 'c.libelle')->get(); foreach (`$services as `$service) { echo \"  • {`$service->nom_service} → {`$service->libelle}\n\"; }"

Write-Host ""
Write-Host "┌─────────────────────────────────────────┐" -ForegroundColor Cyan
Write-Host "│          Prochaines Étapes              │" -ForegroundColor Cyan
Write-Host "└─────────────────────────────────────────┘" -ForegroundColor Cyan
Write-Host ""
Write-Host "1. Tester l'envoi d'un SMS :" -ForegroundColor White
Write-Host "   php artisan tinker" -ForegroundColor Blue
Write-Host "   envoyer_sms_par_service('prise_en_charge', '0707696592', 'Test');" -ForegroundColor Blue
Write-Host ""
Write-Host "2. Voir la documentation complète :" -ForegroundColor White
Write-Host "   Get-Content SYSTEME_SMS_PAR_SERVICE.md" -ForegroundColor Blue
Write-Host ""
Write-Host "3. Consulter les logs :" -ForegroundColor White
Write-Host "   Get-Content storage/logs/laravel.log -Tail 50 -Wait | Select-String 'Envoi SMS'" -ForegroundColor Blue
Write-Host ""
Write-Host "4. Accéder à l'API :" -ForegroundColor White
Write-Host "   Invoke-RestMethod -Uri 'http://localhost/service-sms/list' -Method Get" -ForegroundColor Blue
Write-Host ""

Show-Success "Configuration terminée avec succès !"
Write-Host ""
