<?php
/**
 * Test direct de la base de données pour les pathologies
 * Ce fichier teste directement les requêtes SQL sans passer par Laravel
 */

// Configuration de la base de données (à adapter selon votre configuration)
$host = 'localhost';
$dbname = 'votre_base_de_donnees'; // Remplacer par le nom de votre base
$username = 'votre_utilisateur';    // Remplacer par votre nom d'utilisateur
$password = 'votre_mot_de_passe';   // Remplacer par votre mot de passe

echo "<h1>🔍 Test Direct de la Base de Données - Pathologies</h1>";

// Test 1: Connexion à la base de données
echo "<h2>1. Test de Connexion à la Base de Données</h2>";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✅ Connexion à la base de données réussie<br>";
} catch (PDOException $e) {
    echo "❌ Erreur de connexion: " . $e->getMessage() . "<br>";
    echo "<p><strong>Note:</strong> Modifiez les paramètres de connexion en haut de ce fichier</p>";
    exit;
}

// Test 2: Vérification des tables
echo "<h2>2. Vérification des Tables</h2>";

$tables_to_check = [
    'client',
    'adherent',
    'police',
    'filiation',
    'patho_declare',
    'pathologie',
    'typathologie'
];

foreach ($tables_to_check as $table) {
    try {
        $stmt = $pdo->query("SHOW TABLES LIKE '$table'");
        if ($stmt->rowCount() > 0) {
            echo "✅ Table '$table' existe<br>";

            // Compter les lignes
            $count_stmt = $pdo->query("SELECT COUNT(*) as count FROM $table");
            $count = $count_stmt->fetch(PDO::FETCH_ASSOC)['count'];
            echo "   📊 Nombre de lignes: $count<br>";
        } else {
            echo "❌ Table '$table' n'existe pas<br>";
        }
    } catch (PDOException $e) {
        echo "❌ Erreur lors de la vérification de la table '$table': " . $e->getMessage() . "<br>";
    }
}

// Test 3: Vérification des données clients
echo "<h2>3. Vérification des Données Clients</h2>";

try {
    $stmt = $pdo->query("SELECT numcli, nomcli FROM client LIMIT 5");
    $clients = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (count($clients) > 0) {
        echo "✅ Clients trouvés dans la base<br>";
        echo "📋 Liste des premiers clients:<br>";
        echo "<ul>";
        foreach ($clients as $client) {
            echo "<li>ID: {$client['numcli']} - Nom: {$client['nomcli']}</li>";
        }
        echo "</ul>";

        // Utiliser le premier client pour les tests
        $client_id = $clients[0]['numcli'];
        echo "🎯 Client sélectionné pour les tests: ID {$client_id} ({$clients[0]['nomcli']})<br>";
    } else {
        echo "❌ Aucun client trouvé dans la base<br>";
        exit;
    }
} catch (PDOException $e) {
    echo "❌ Erreur lors de la récupération des clients: " . $e->getMessage() . "<br>";
    exit;
}

// Test 4: Test des requêtes de pathologies
echo "<h2>4. Test des Requêtes de Pathologies</h2>";

// Test 4.1: Pathologies des assurés principaux
echo "<h3>4.1 Pathologies des Assurés Principaux</h3>";

$sql_assures = "SELECT
                    COALESCE(t.libtypat, 'Non classé') AS libtypat,
                    COUNT(DISTINCT a.matricule) AS nombre_assures,
                    COUNT(pd.codpat) AS nombre_pathologies
                FROM adherent a
                INNER JOIN police pol ON a.polrempl = pol.polrempl
                INNER JOIN client c ON pol.numcli = c.numcli
                LEFT JOIN patho_declare pd ON a.matricule = pd.matricule
                LEFT JOIN pathologie p ON pd.codpat = p.codpat
                LEFT JOIN typathologie t ON p.typat = t.typat
                WHERE c.numcli = :client_id
                AND a.codefiliation = 1
                AND a.datret IS NULL
                AND a.carte >= 0
                GROUP BY t.typat, t.libtypat
                ORDER BY libtypat";

try {
    $stmt = $pdo->prepare($sql_assures);
    $stmt->execute(['client_id' => $client_id]);
    $result_assures = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "✅ Requête exécutée avec succès<br>";
    echo "📊 Nombre de résultats: " . count($result_assures) . "<br>";

    if (count($result_assures) > 0) {
        echo "📋 Résultats:<br>";
        echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
        echo "<tr><th>Type Pathologie</th><th>Nombre d'Assurés</th><th>Nombre de Pathologies</th></tr>";
        foreach ($result_assures as $row) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['libtypat']) . "</td>";
            echo "<td>" . htmlspecialchars($row['nombre_assures']) . "</td>";
            echo "<td>" . htmlspecialchars($row['nombre_pathologies']) . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "⚠️ Aucun résultat pour ce client<br>";

        // Vérifier pourquoi pas de résultats
        echo "<h4>🔍 Diagnostic - Vérification des données de base</h4>";

        // Vérifier les adherents
        $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM adherent a
                              INNER JOIN police pol ON a.polrempl = pol.polrempl
                              WHERE pol.numcli = :client_id AND a.codefiliation = 1");
        $stmt->execute(['client_id' => $client_id]);
        $count_adherents = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        echo "📊 Nombre d'adherents principaux (codefiliation = 1): $count_adherents<br>";

        // Vérifier les pathologies
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM patho_declare");
        $count_pathos = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        echo "📊 Nombre total de pathologies déclarées: $count_pathos<br>";

        // Vérifier les types de pathologies
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM typathologie");
        $count_types = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        echo "📊 Nombre de types de pathologies: $count_types<br>";
    }

} catch (PDOException $e) {
    echo "❌ Erreur lors de l'exécution de la requête: " . $e->getMessage() . "<br>";
    echo "SQL: " . $sql_assures . "<br>";
}

// Test 4.2: Pathologies des bénéficiaires
echo "<h3>4.2 Pathologies des Bénéficiaires</h3>";

$sql_beneficiaires = "SELECT
                        f.libfiliation,
                        COALESCE(t.libtypat, 'Non classé') AS libtypat,
                        COUNT(DISTINCT a.matricule) as nombre_beneficiaires,
                        COUNT(pd.codpat) as nombre_pathologies
                    FROM adherent a
                    INNER JOIN filiation f ON a.codefiliation = f.codefiliation
                    INNER JOIN police pol ON a.polrempl = pol.polrempl
                    INNER JOIN client c ON pol.numcli = c.numcli
                    LEFT JOIN patho_declare pd ON a.matricule = pd.matricule
                    LEFT JOIN pathologie p ON pd.codpat = p.codpat
                    LEFT JOIN typathologie t ON p.typat = t.typat
                    WHERE c.numcli = :client_id
                    AND a.codefiliation != 1
                    AND a.datret IS NULL
                    AND a.carte >= 0
                    GROUP BY f.codefiliation, f.libfiliation, t.typat, t.libtypat
                    ORDER BY f.codefiliation, f.libfiliation, libtypat";

try {
    $stmt = $pdo->prepare($sql_beneficiaires);
    $stmt->execute(['client_id' => $client_id]);
    $result_beneficiaires = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "✅ Requête exécutée avec succès<br>";
    echo "📊 Nombre de résultats: " . count($result_beneficiaires) . "<br>";

    if (count($result_beneficiaires) > 0) {
        echo "📋 Résultats:<br>";
        echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
        echo "<tr><th>Filiation</th><th>Type Pathologie</th><th>Nombre de Bénéficiaires</th><th>Nombre de Pathologies</th></tr>";
        foreach ($result_beneficiaires as $row) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['libfiliation']) . "</td>";
            echo "<td>" . htmlspecialchars($row['libtypat']) . "</td>";
            echo "<td>" . htmlspecialchars($row['nombre_beneficiaires']) . "</td>";
            echo "<td>" . htmlspecialchars($row['nombre_pathologies']) . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "⚠️ Aucun résultat pour ce client<br>";

        // Vérifier pourquoi pas de résultats
        echo "<h4>🔍 Diagnostic - Vérification des données de base</h4>";

        // Vérifier les adherents bénéficiaires
        $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM adherent a
                              INNER JOIN police pol ON a.polrempl = pol.polrempl
                              WHERE pol.numcli = :client_id AND a.codefiliation != 1");
        $stmt->execute(['client_id' => $client_id]);
        $count_beneficiaires = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        echo "📊 Nombre d'adherents bénéficiaires (codefiliation != 1): $count_beneficiaires<br>";

        // Vérifier les filiations
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM filiation");
        $count_filiations = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        echo "📊 Nombre total de filiations: $count_filiations<br>";
    }

} catch (PDOException $e) {
    echo "❌ Erreur lors de l'exécution de la requête: " . $e->getMessage() . "<br>";
    echo "SQL: " . $sql_beneficiaires . "<br>";
}

// Test 5: Vérification des données de test
echo "<h2>5. Création de Données de Test</h2>";

if (count($result_assures) == 0 && count($result_beneficiaires) == 0) {
    echo "<h3>5.1 Données de Test pour les Graphiques</h3>";

    // Créer des données de test
    $donnees_test = [
        'pathologies_assures_principaux' => [
            [
                'libtypat' => 'Cardiovasculaire',
                'nombre_assures' => 15,
                'nombre_pathologies' => 23
            ],
            [
                'libtypat' => 'Respiratoire',
                'nombre_assures' => 8,
                'nombre_pathologies' => 12
            ],
            [
                'libtypat' => 'Diabète',
                'nombre_assures' => 12,
                'nombre_pathologies' => 18
            ]
        ],
        'pathologies_beneficiaires' => [
            [
                'libfiliation' => 'Conjoint',
                'nombre_beneficiaires' => 45,
                'nombre_pathologies' => 67
            ],
            [
                'libfiliation' => 'Enfant 1',
                'nombre_beneficiaires' => 38,
                'nombre_pathologies' => 52
            ],
            [
                'libfiliation' => 'Enfant 2',
                'nombre_beneficiaires' => 42,
                'nombre_pathologies' => 58
            ]
        ]
    ];

    echo "📊 Données de test créées:<br>";
    echo "<ul>";
    echo "<li>Pathologies assurés principaux: " . count($donnees_test['pathologies_assures_principaux']) . " éléments</li>";
    echo "<li>Pathologies bénéficiaires: " . count($donnees_test['pathologies_beneficiaires']) . " éléments</li>";
    echo "</ul>";

    // Simuler le JSON pour JavaScript
    echo "<h3>5.2 JSON pour JavaScript</h3>";
    $json_assures = json_encode($donnees_test['pathologies_assures_principaux']);
    $json_beneficiaires = json_encode($donnees_test['pathologies_beneficiaires']);

    echo "<h4>JSON Assurés Principaux:</h4>";
    echo "<pre>" . htmlspecialchars($json_assures) . "</pre>";

    echo "<h4>JSON Bénéficiaires:</h4>";
    echo "<pre>" . htmlspecialchars($json_beneficiaires) . "</pre>";

    echo "<h3>5.3 Code JavaScript de Test</h3>";
    echo "<p>Vous pouvez utiliser ce code JavaScript pour tester les graphiques :</p>";
    echo "<pre><code>";
    echo "// Données de test\n";
    echo "var dataAssures = " . $json_assures . ";\n";
    echo "var dataBeneficiaires = " . $json_beneficiaires . ";\n";
    echo "\n";
    echo "console.log('Données assurés:', dataAssures);\n";
    echo "console.log('Données bénéficiaires:', dataBeneficiaires);\n";
    echo "</code></pre>";
}

// Test 6: Résumé et recommandations
echo "<h2>6. Résumé et Recommandations</h2>";

$total_assures = count($result_assures);
$total_beneficiaires = count($result_beneficiaires);

echo "<h3>6.1 État des Données</h3>";
echo "<ul>";
echo "<li>Pathologies assurés principaux: <strong>" . ($total_assures > 0 ? "✅ {$total_assures} éléments" : "❌ Aucune donnée") . "</strong></li>";
echo "<li>Pathologies bénéficiaires: <strong>" . ($total_beneficiaires > 0 ? "✅ {$total_beneficiaires} éléments" : "❌ Aucune donnée") . "</strong></li>";
echo "</ul>";

echo "<h3>6.2 Actions Recommandées</h3>";

if ($total_assures == 0 && $total_beneficiaires == 0) {
    echo "<div style='background: #fff3cd; border: 1px solid #ffeaa7; padding: 15px; border-radius: 5px;'>";
    echo "<h4>⚠️ Aucune donnée trouvée</h4>";
    echo "<p>Les graphiques ne peuvent pas s'afficher car il n'y a pas de données de pathologies dans la base.</p>";
    echo "<p><strong>Solutions possibles :</strong></p>";
    echo "<ol>";
    echo "<li>Vérifier que les tables contiennent des données</li>";
    echo "<li>Vérifier que les requêtes SQL sont correctes</li>";
    echo "<li>Vérifier les permissions d'accès aux tables</li>";
    echo "<li>Utiliser des données de test temporairement</li>";
    echo "</ol>";
    echo "</div>";
} elseif ($total_assures == 0 || $total_beneficiaires == 0) {
    echo "<div style='background: #d1ecf1; border: 1px solid #bee5eb; padding: 15px; border-radius: 5px;'>";
    echo "<h4>⚠️ Données partielles</h4>";
    echo "<p>Certaines données sont disponibles, mais pas toutes. Vérifiez les requêtes SQL.</p>";
    echo "</div>";
} else {
    echo "<div style='background: #d4edda; border: 1px solid #c3e6cb; padding: 15px; border-radius: 5px;'>";
    echo "<h4>✅ Données disponibles</h4>";
    echo "<p>Toutes les données sont disponibles. Le problème pourrait être dans le JavaScript ou l'affichage HTML.</p>";
    echo "</div>";
}

echo "<hr>";
echo "<p><strong>Note:</strong> Ce test vérifie uniquement la base de données. Pour les problèmes d'affichage, consultez la console du navigateur.</p>";
?>
