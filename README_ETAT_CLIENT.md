# Système d'État Client - Documentation

## Vue d'ensemble

Ce système permet de générer des rapports d'état complets pour les clients de l'assurance, incluant toutes les données demandées dans un document imprimable avec graphiques.

## Fonctionnalités

### 1. Données incluses dans le rapport

- **Nombre de bénéficiaires par filiation par produit**
- **Nombre de bénéficiaires par filiation par produit ayant consommé**
- **Cumul des factures reçues** (nombre, montant total, montant moyen)
- **État des factures reçues mois/mois** avec graphique d'évolution
- **État global des consommations par famille par produit**
- **État global des consommations par famille par produit en pharmacie**
- **État nombre de pathologies des assurés principaux**
- **État nombre de pathologies des bénéficiaires**

### 2. Caractéristiques du rapport

- **Page de garde** avec nom du client et période
- **Mise en page optimisée** pour l'impression
- **Graphiques interactifs** dans l'aperçu
- **Export PDF** professionnel
- **Navigation par sections** numérotées
- **Pied de page** avec informations du rapport

## Structure des fichiers

### Contrôleur
- `app/Http/Controllers/EtatClientController.php` - Contrôleur principal

### Vues
- `resources/views/etat_client/index.blade.php` - Vue principale (standalone)
- `resources/views/etat_client/apercu.blade.php` - Vue d'aperçu avec graphiques
- `resources/views/etat_client/rapport.blade.php` - Vue PDF pour l'impression
- `resources/views/ajax/etat_client/form.blade.php` - Vue intégrée au système existant

### Routes
- `GET /etat-client` - Page principale
- `POST /etat-client/generer` - Génération du PDF
- `POST /etat-client/apercu` - Aperçu du rapport

## Installation et configuration

### 1. Dépendances requises

Le système utilise :
- **Laravel** (framework PHP)
- **DomPDF** pour la génération de PDF
- **Chart.js** pour les graphiques
- **Bootstrap** pour l'interface utilisateur

### 2. Configuration

Assurez-vous que le package DomPDF est installé :
```bash
composer require barryvdh/laravel-dompdf
```

### 3. Base de données

Le système nécessite les tables suivantes :
- `client` - Informations des clients
- `adherent` - Bénéficiaires
- `filiation` - Types de filiation
- `produit` - Produits d'assurance
- `police` - Polices d'assurance
- `recepsin` - Réceptions/factures
- `decompt` - Détails des factures
- `reglement` - Règlements
- `presta` - Prestataires
- `pathologie` - Pathologies des assurés

## Utilisation

### 1. Accès au système

1. Connectez-vous à l'application
2. Allez dans le menu **Statistiques** → **État Client**
3. Sélectionnez un client et une période
4. Cliquez sur **Aperçu** pour voir le rapport
5. Cliquez sur **Générer le PDF** pour télécharger

### 2. Sélection des paramètres

- **Client** : Choisissez parmi la liste des clients disponibles
- **Date de début** : Date de début de la période d'analyse
- **Date de fin** : Date de fin de la période d'analyse

### 3. Aperçu et génération

- **Aperçu** : Affiche le rapport complet avec graphiques dans une modal
- **Génération PDF** : Crée un document PDF imprimable

## Personnalisation

### 1. Ajout de nouvelles sections

Pour ajouter une nouvelle section au rapport :

1. Ajoutez la méthode dans `EtatClientController`
2. Mettez à jour la méthode `recupererDonneesRapport()`
3. Ajoutez la section dans les vues `apercu.blade.php` et `rapport.blade.php`

### 2. Modification du style

Les styles sont définis dans :
- **Aperçu** : CSS inline dans `apercu.blade.php`
- **PDF** : CSS dans `rapport.blade.php`

### 3. Ajout de graphiques

Utilisez Chart.js pour ajouter de nouveaux graphiques :
```javascript
new Chart(ctx, {
    type: 'bar', // ou 'line', 'pie', etc.
    data: { /* données */ },
    options: { /* options */ }
});
```

## Sécurité

- **Validation des entrées** : Toutes les données sont validées
- **Authentification** : Accès protégé par middleware d'authentification
- **CSRF Protection** : Protection contre les attaques CSRF
- **Permissions** : Intégration avec le système de permissions existant

## Performance

### 1. Optimisations des requêtes

- Requêtes SQL optimisées avec JOINs appropriés
- Index recommandés sur les colonnes fréquemment utilisées
- Pagination pour les gros volumes de données

### 2. Cache

- Mise en cache des données statiques (clients, filiations, produits)
- Cache des rapports générés (optionnel)

## Maintenance

### 1. Logs

Le système génère des logs pour :
- Génération de rapports
- Erreurs de génération
- Accès aux fonctionnalités

### 2. Sauvegarde

- Sauvegarde automatique des rapports générés
- Archivage des anciens rapports

## Support et dépannage

### 1. Problèmes courants

- **Erreur PDF** : Vérifiez l'installation de DomPDF
- **Données manquantes** : Vérifiez la structure de la base de données
- **Graphiques non affichés** : Vérifiez la connexion internet pour Chart.js

### 2. Débogage

Activez le mode debug dans Laravel pour plus d'informations :
```php
// config/app.php
'debug' => env('APP_DEBUG', true),
```

## Évolutions futures

### 1. Fonctionnalités prévues

- Export Excel des données
- Rapports automatisés par email
- Tableau de bord en temps réel
- Comparaison entre périodes

### 2. Intégrations

- API REST pour accès externe
- Webhooks pour notifications
- Intégration avec d'autres systèmes

## Contact

Pour toute question ou support, contactez l'équipe de développement.

---

**Version** : 1.0  
**Date** : {{ date('d/m/Y') }}  
**Auteur** : Système d'État Client
