# Solution pour l'erreur "No space left on device" MySQL

## Problème
```
Illuminate\Database\QueryException: SQLSTATE[HY000]: General error: 3 Error writing file '/var/mysqltmp/MYctp1BS' (Errcode: 28 - No space left on device)
```

## Cause
MySQL n'a plus d'espace disque pour créer des fichiers temporaires nécessaires à l'exécution des requêtes.

## Solutions appliquées

### 1. ✅ Nettoyage du système de fichiers
- **Script créé** : `cleanup_storage.php`
- **Résultat** : Libération de plusieurs GB d'espace
- **Espace libre actuel** : 32.62 GB (93.14% utilisé)

### 2. ✅ Optimisation de la configuration MySQL
- **Fichier modifié** : `config/database.php`
- **Ajouts** :
  - `PDO::MYSQL_ATTR_USE_BUFFERED_QUERY => true`
  - `PDO::ATTR_EMULATE_PREPARES => false`
  - `PDO::MYSQL_ATTR_LOCAL_INFILE => false`

### 3. ✅ Script d'optimisation de base de données
- **Script créé** : `optimize_database.php`
- **Fonctionnalités** :
  - Analyse et optimisation des tables
  - Nettoyage des logs MySQL
  - Suppression des tables temporaires
  - Vérification de l'espace disque

## Actions à effectuer

### 🔧 **Immédiatement**

1. **Exécuter le script d'optimisation de base de données** :
   ```bash
   php optimize_database.php
   ```

2. **Redémarrer le service MySQL** :
   ```bash
   # Windows
   net stop mysql && net start mysql
   
   # XAMPP
   # Redémarrer MySQL via le panneau de contrôle
   
   # Linux
   sudo systemctl restart mysql
   ```

3. **Vérifier l'espace disque** :
   ```bash
   # Windows
   wmic logicaldisk get size,freespace,caption
   
   # Linux
   df -h
   ```

### 📋 **Maintenance préventive**

1. **Configurer la rotation des logs MySQL** :
   ```ini
   # Dans my.cnf ou my.ini
   [mysqld]
   log-error = /var/log/mysql/error.log
   max_binlog_size = 100M
   expire_logs_days = 7
   ```

2. **Nettoyer régulièrement** :
   ```bash
   # Exécuter mensuellement
   php cleanup_storage.php
   php optimize_database.php
   ```

3. **Surveiller l'espace disque** :
   - Maintenir au moins 20% d'espace libre
   - Surveiller la croissance des logs
   - Archiver les anciennes données

### 🚨 **En cas de récurrence**

1. **Augmenter l'espace disque** :
   - Ajouter un disque dur
   - Étendre la partition existante
   - Utiliser un disque externe

2. **Optimiser les requêtes** :
   - Ajouter des index appropriés
   - Limiter les résultats avec LIMIT
   - Utiliser des requêtes paginées

3. **Archiver les données** :
   - Déplacer les anciennes données
   - Compresser les logs
   - Supprimer les données obsolètes

## Fichiers créés/modifiés

- ✅ `cleanup_storage.php` - Script de nettoyage système
- ✅ `optimize_database.php` - Script d'optimisation MySQL
- ✅ `config/database.php` - Configuration optimisée
- ✅ `SOLUTION_ESPACE_DISQUE_MYSQL.md` - Cette documentation

## Vérification

Après application des solutions :

1. **Test de connexion MySQL** :
   ```bash
   mysql -u username -p -e "SELECT 1;"
   ```

2. **Vérification de l'espace** :
   ```bash
   php cleanup_storage.php
   ```

3. **Test de l'application** :
   - Accéder à l'application web
   - Exécuter des requêtes complexes
   - Vérifier les logs d'erreur

## Prévention

- **Surveillance automatique** : Configurer des alertes d'espace disque
- **Nettoyage automatique** : Créer des tâches cron/scheduled tasks
- **Backup régulier** : Sauvegarder avant nettoyage
- **Documentation** : Maintenir cette documentation à jour

## Support

En cas de problème persistant :
1. Vérifier les logs MySQL : `/var/log/mysql/error.log`
2. Consulter les logs Laravel : `storage/logs/laravel.log`
3. Vérifier l'espace disque du serveur
4. Contacter l'administrateur système
