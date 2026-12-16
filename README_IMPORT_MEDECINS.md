# Import des Médecins - Documentation

## Format du fichier CSV

Le fichier CSV doit contenir les colonnes suivantes dans l'ordre :

```
nom_medecin,specialite,numero_ordre
```

### Description des colonnes :

1. **nom_medecin** (varchar 90) : Nom complet du médecin
   - Exemple : "Dr. KOUASSI Jean"
   - Maximum 90 caractères

2. **specialite** (varchar 90) : Spécialité médicale
   - Exemple : "Cardiologue", "Pédiatre", "Dermatologue"
   - Maximum 90 caractères

3. **numero_ordre** (varchar 10) : Numéro d'ordre du médecin
   - Exemple : "12345"
   - Maximum 10 caractères
   - Peut contenir des chiffres ou du texte

### Exemple de fichier CSV :

```csv
nom_medecin,specialite,numero_ordre
Dr. KOUASSI Jean,Cardiologue,12345
Dr. TRAORE Mariam,Pédiatre,12346
Dr. OUATTARA Pierre,Dermatologue,12347
Dr. KONE Fatou,Gynécologue,12348
Dr. DIABATE Moussa,Neurologue,12349
```

## Processus d'import

### Étape 1 : Sélection du prestataire
- Choisir le prestataire de santé dans la liste déroulante
- Le prestataire doit exister dans la base de données

### Étape 2 : Chargement du fichier
- Sélectionner un fichier CSV, XLSX ou TXT
- Le fichier doit respecter le format attendu

### Étape 3 : Extraction des données
- Cliquer sur "Extraire & lister les données"
- Le système valide et affiche les données extraites
- Vérifications effectuées :
  - Format du fichier
  - Données non vides
  - Longueur des champs respectée
  - Prestataire valide

### Étape 4 : Enregistrement
- Cliquer sur "Enregistrer les données"
- Le système insère les médecins dans la base de données
- Vérifications effectuées :
  - Médecin n'existe pas déjà (par nom)
  - Numéro d'ordre n'est pas déjà utilisé
  - Gestion des erreurs avec messages détaillés

## Structure de la table medecin

```sql
CREATE TABLE medecin (
  codmed int(11) NOT NULL AUTO_INCREMENT,
  nomedecin varchar(90) NOT NULL,
  codpresta varchar(10) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL,
  specialitemed varchar(90) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  numordre varchar(10) DEFAULT NULL,
  etat varchar(7) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  contact varchar(15) DEFAULT NULL,
  PRIMARY KEY (codmed)
);
```

## Messages d'erreur possibles

- **"Veuillez sélectionner un prestataire"** : Aucun prestataire sélectionné
- **"Le prestataire sélectionné n'existe pas"** : Le prestataire n'existe pas en base
- **"Le fichier est introuvable"** : Problème lors du téléchargement du fichier
- **"Le fichier n'a pas une extension correcte"** : Format de fichier non supporté
- **"Aucune donnée trouvée"** : Le fichier ne contient pas de données valides
- **"Le médecin 'X' existe déjà"** : Médecin déjà présent en base
- **"Le numéro d'ordre 'X' est déjà utilisé"** : Numéro d'ordre déjà attribué

## Validation des données

Le système effectue les validations suivantes :

1. **Format du fichier** : CSV, XLSX ou TXT
2. **Prestataire** : Doit exister en base de données
3. **Données requises** : nom_medecin, specialite, numero_ordre non vides
4. **Longueur des champs** : Respect des limites de la base de données
5. **Doublons** : Vérification des médecins et numéros d'ordre existants
6. **Intégrité** : Gestion des erreurs lors de l'insertion

## Statut par défaut

- **etat** : "Actif" (par défaut)
- **contact** : Vide (par défaut)
- **codmed** : Auto-incrémenté par la base de données 