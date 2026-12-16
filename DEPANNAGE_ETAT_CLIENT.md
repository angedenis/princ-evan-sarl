# Guide de Dépannage - État Client

## Problème : Page bloquée sur le loading

Si la page d'état client reste bloquée sur le loading avec le logo, suivez ce guide de dépannage.

## 🔍 **Diagnostic du problème**

### 1. Vérifier les erreurs dans la console du navigateur

1. Ouvrez la page d'état client
2. Appuyez sur **F12** pour ouvrir les outils de développement
3. Allez dans l'onglet **Console**
4. Regardez s'il y a des erreurs JavaScript ou des erreurs 500/404

### 2. Vérifier les logs Laravel

```bash
# Vérifier les logs d'erreur
tail -f storage/logs/laravel.log

# Ou voir les dernières erreurs
tail -n 50 storage/logs/laravel.log
```

### 3. Tester la base de données

Exécutez le fichier de test :
```bash
php test_etat_client_simple.php
```

## 🛠️ **Solutions possibles**

### Solution 1 : Problème de route

**Symptôme** : Erreur 404 ou route non trouvée

**Solution** :
1. Vérifiez que les routes sont bien définies dans `routes/web.php`
2. Videz le cache des routes :
```bash
php artisan route:clear
php artisan config:clear
php artisan cache:clear
```

### Solution 2 : Problème de contrôleur

**Symptôme** : Erreur 500 ou page blanche

**Solution** :
1. Vérifiez que le contrôleur `dashboard.php` contient bien le case `"etat_client"`
2. Vérifiez que la méthode `recupererDonneesRapport` est bien définie
3. Vérifiez que toutes les méthodes privées sont présentes

### Solution 3 : Problème de vue

**Symptôme** : Erreur de template ou vue non trouvée

**Solution** :
1. Vérifiez que le fichier `resources/views/ajax/etat_client/form.blade.php` existe
2. Vérifiez que la vue n'a pas d'erreurs de syntaxe
3. Videz le cache des vues :
```bash
php artisan view:clear
```

### Solution 4 : Problème de base de données

**Symptôme** : Erreur SQL ou timeout

**Solution** :
1. Vérifiez la connexion à la base de données
2. Vérifiez que toutes les tables nécessaires existent
3. Vérifiez les permissions d'accès à la base de données

### Solution 5 : Problème de JavaScript

**Symptôme** : Erreurs JavaScript dans la console

**Solution** :
1. Vérifiez que jQuery et Bootstrap sont chargés
2. Vérifiez que la fonction `appelle_page` existe
3. Vérifiez que SweetAlert2 est disponible

## 📋 **Vérifications à effectuer**

### 1. Structure des fichiers

```
app/Http/Controllers/dashboard.php          ✓ Doit contenir le case "etat_client"
resources/views/ajax/etat_client/form.blade.php  ✓ Doit exister et être valide
routes/web.php                              ✓ Doit contenir les routes
resources/views/components/menu.blade.php   ✓ Doit contenir le lien du menu
```

### 2. Contrôleur dashboard.php

Vérifiez que le case suivant existe :
```php
case "etat_client":
    $page_data['bandeau'] = "Rapport d'État Client";
    $page_data['clients'] = $all_model->get_table('client');
    return view('ajax.etat_client.form', $page_data);
break;
```

### 3. Méthodes privées

Vérifiez que toutes ces méthodes sont présentes :
- `recupererDonneesRapport()`
- `getBeneficiairesParFiliationProduit()`
- `getBeneficiairesAyantConsomme()`
- `getCumulFacturesRecues()`
- `getEtatFacturesMoisMois()`
- `getConsommationsParFamilleProduit()`
- `getConsommationsPharmacie()`
- `getPathologiesAssuresPrincipaux()`
- `getPathologiesBeneficiaires()`

### 4. Base de données

Vérifiez que ces tables existent et contiennent des données :
- `client`
- `adherent`
- `filiation`
- `produit`
- `police`
- `recepsin`
- `decompt`
- `reglement`
- `presta`
- `pathologie`

## 🚀 **Test de fonctionnement**

### 1. Test simple

```bash
php test_etat_client_simple.php
```

### 2. Test via l'interface

1. Allez dans le menu **Statistiques** → **État Client**
2. Sélectionnez un client
3. Choisissez une période
4. Cliquez sur **Aperçu**

### 3. Test des routes

```bash
# Vérifier que la route est bien enregistrée
php artisan route:list | grep etat
```

## 🔧 **Corrections automatiques**

### 1. Vider tous les caches

```bash
php artisan optimize:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan cache:clear
```

### 2. Redémarrer le serveur

```bash
# Si vous utilisez artisan serve
php artisan serve

# Si vous utilisez un serveur web (Apache/Nginx)
sudo service apache2 restart
# ou
sudo service nginx restart
```

### 3. Vérifier les permissions

```bash
# Donner les bonnes permissions aux dossiers
chmod -R 755 storage/
chmod -R 755 bootstrap/cache/
```

## 📞 **Support**

Si le problème persiste après avoir suivi ce guide :

1. **Collectez les informations** :
   - Erreurs de la console du navigateur
   - Logs Laravel
   - Résultat du test simple
   - Version de PHP et Laravel

2. **Contactez l'équipe de développement** avec ces informations

## ✅ **Vérification finale**

Après avoir appliqué les corrections :

1. ✅ La page se charge sans erreur
2. ✅ Le formulaire s'affiche correctement
3. ✅ La liste des clients se charge
4. ✅ L'aperçu fonctionne
5. ✅ La génération PDF fonctionne

---

**Dernière mise à jour** : {{ date('d/m/Y H:i') }}
**Version du guide** : 1.0
