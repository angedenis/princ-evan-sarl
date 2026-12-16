<?php
/**
 * Test de transmission des données vers les graphiques
 * Ce fichier simule le processus complet pour identifier où les données sont perdues
 */

// Simuler l'environnement Laravel
require_once 'vendor/autoload.php';

use Illuminate\Support\Facades\DB;
use App\Http\Controllers\EtatClientController;

echo "<h1>🔍 Test de Transmission des Données vers les Graphiques</h1>";

// Test 1: Vérification des méthodes du contrôleur
echo "<h2>1. Test des Méthodes du Contrôleur</h2>";

try {
    $controller = new EtatClientController();
    echo "✅ Contrôleur instancié avec succès<br>";
} catch (Exception $e) {
    echo "❌ Erreur lors de l'instanciation du contrôleur: " . $e->getMessage() . "<br>";
    exit;
}

// Test 2: Test avec un client ID valide
$client_id = 1; // Remplacer par un ID client valide de votre base
echo "<h2>2. Test avec Client ID: {$client_id}</h2>";

// Test des méthodes de pathologies
try {
    echo "<h3>2.1 Test getPathologiesAssuresPrincipaux</h3>";

    // Utiliser la réflexion pour accéder aux méthodes privées
    $reflection = new ReflectionClass($controller);
    $method = $reflection->getMethod('getPathologiesAssuresPrincipaux');
    $method->setAccessible(true);

    $pathologies_assures = $method->invoke($controller, $client_id);

    echo "✅ Méthode exécutée avec succès<br>";
    echo "📊 Nombre d'éléments retournés: " . count($pathologies_assures) . "<br>";

    if (count($pathologies_assures) > 0) {
        echo "📋 Premier élément:<br>";
        echo "<pre>" . print_r($pathologies_assures[0], true) . "</pre>";

        echo "📋 Structure des données:<br>";
        echo "<ul>";
        foreach ($pathologies_assures as $index => $item) {
            echo "<li>Élément {$index}: " . json_encode($item) . "</li>";
        }
        echo "</ul>";
    } else {
        echo "⚠️ Aucune donnée retournée<br>";
    }

} catch (Exception $e) {
    echo "❌ Erreur lors de l'exécution de getPathologiesAssuresPrincipaux: " . $e->getMessage() . "<br>";
    echo "Stack trace: " . $e->getTraceAsString() . "<br>";
}

try {
    echo "<h3>2.2 Test getPathologiesBeneficiaires</h3>";

    $method = $reflection->getMethod('getPathologiesBeneficiaires');
    $method->setAccessible(true);

    $pathologies_beneficiaires = $method->invoke($controller, $client_id, 100);

    echo "✅ Méthode exécutée avec succès<br>";
    echo "📊 Nombre d'éléments retournés: " . count($pathologies_beneficiaires) . "<br>";

    if (count($pathologies_beneficiaires) > 0) {
        echo "📋 Premier élément:<br>";
        echo "<pre>" . print_r($pathologies_beneficiaires[0], true) . "</pre>";

        echo "📋 Structure des données:<br>";
        echo "<ul>";
        foreach ($pathologies_beneficiaires as $index => $item) {
            echo "<li>Élément {$index}: " . json_encode($item) . "</li>";
        }
        echo "</ul>";
    } else {
        echo "⚠️ Aucune donnée retournée<br>";
    }

} catch (Exception $e) {
    echo "❌ Erreur lors de l'exécution de getPathologiesBeneficiaires: " . $e->getMessage() . "<br>";
    echo "Stack trace: " . $e->getTraceAsString() . "<br>";
}

// Test 3: Test de la méthode recupererDonneesRapport
echo "<h2>3. Test de recupererDonneesRapport</h2>";

try {
    $method = $reflection->getMethod('recupererDonneesRapport');
    $method->setAccessible(true);

    $date_debut = '2024-01-01';
    $date_fin = '2024-12-31';
    $options = ['preview' => false, 'limit_rows' => 100];

    $donnees = $method->invoke($controller, $client_id, $date_debut, $date_fin, $options);

    echo "✅ Méthode recupererDonneesRapport exécutée avec succès<br>";
    echo "📊 Clés disponibles dans les données:<br>";
    echo "<ul>";
    foreach (array_keys($donnees) as $key) {
        $count = is_array($donnees[$key]) ? count($donnees[$key]) : 'N/A';
        echo "<li><strong>{$key}</strong>: {$count} éléments</li>";
    }
    echo "</ul>";

    // Vérifier spécifiquement les données de pathologies
    echo "<h3>3.1 Vérification des données de pathologies</h3>";

    if (isset($donnees['pathologies_assures_principaux'])) {
        echo "✅ pathologies_assures_principaux présent<br>";
        echo "📊 Nombre d'éléments: " . count($donnees['pathologies_assures_principaux']) . "<br>";
        if (count($donnees['pathologies_assures_principaux']) > 0) {
            echo "📋 Premier élément: " . json_encode($donnees['pathologies_assures_principaux'][0]) . "<br>";
        }
    } else {
        echo "❌ pathologies_assures_principaux manquant<br>";
    }

    if (isset($donnees['pathologies_beneficiaires'])) {
        echo "✅ pathologies_beneficiaires présent<br>";
        echo "📊 Nombre d'éléments: " . count($donnees['pathologies_beneficiaires']) . "<br>";
        if (count($donnees['pathologies_beneficiaires']) > 0) {
            echo "📋 Premier élément: " . json_encode($donnees['pathologies_beneficiaires'][0]) . "<br>";
        }
    } else {
        echo "❌ pathologies_beneficiaires manquant<br>";
    }

} catch (Exception $e) {
    echo "❌ Erreur lors de l'exécution de recupererDonneesRapport: " . $e->getMessage() . "<br>";
    echo "Stack trace: " . $e->getTraceAsString() . "<br>";
}

// Test 4: Test de la base de données
echo "<h2>4. Test Direct de la Base de Données</h2>";

try {
    echo "<h3>4.1 Test SQL pour pathologies assurés principaux</h3>";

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

    $result_assures = DB::select($sql_assures, ['client_id' => $client_id]);

    echo "✅ Requête SQL exécutée avec succès<br>";
    echo "📊 Nombre de résultats: " . count($result_assures) . "<br>";

    if (count($result_assures) > 0) {
        echo "📋 Premier résultat: " . json_encode($result_assures[0]) . "<br>";
    }

} catch (Exception $e) {
    echo "❌ Erreur lors de l'exécution de la requête SQL: " . $e->getMessage() . "<br>";
}

try {
    echo "<h3>4.2 Test SQL pour pathologies bénéficiaires</h3>";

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

    $result_beneficiaires = DB::select($sql_beneficiaires, ['client_id' => $client_id]);

    echo "✅ Requête SQL exécutée avec succès<br>";
    echo "📊 Nombre de résultats: " . count($result_beneficiaires) . "<br>";

    if (count($result_beneficiaires) > 0) {
        echo "📋 Premier résultat: " . json_encode($result_beneficiaires[0]) . "<br>";
    }

} catch (Exception $e) {
    echo "❌ Erreur lors de l'exécution de la requête SQL: " . $e->getMessage() . "<br>";
}

// Test 5: Simulation de la vue Blade
echo "<h2>5. Test de Simulation de la Vue Blade</h2>";

// Créer des données de test
$donnees_test = [
    'pathologies_assures_principaux' => [
        (object)[
            'libtypat' => 'Cardiovasculaire',
            'nombre_assures' => 15,
            'nombre_pathologies' => 23
        ],
        (object)[
            'libtypat' => 'Respiratoire',
            'nombre_assures' => 8,
            'nombre_pathologies' => 12
        ]
    ],
    'pathologies_beneficiaires' => [
        (object)[
            'libfiliation' => 'Conjoint',
            'nombre_beneficiaires' => 45,
            'nombre_pathologies' => 67
        ],
        (object)[
            'libfiliation' => 'Enfant',
            'nombre_beneficiaires' => 38,
            'nombre_pathologies' => 52
        ]
    ]
];

echo "<h3>5.1 Données de test créées</h3>";
echo "📊 pathologies_assures_principaux: " . count($donnees_test['pathologies_assures_principaux']) . " éléments<br>";
echo "📊 pathologies_beneficiaires: " . count($donnees_test['pathologies_beneficiaires']) . " éléments<br>";

// Simuler le JSON encode
echo "<h3>5.2 Test de JSON encode</h3>";
$json_assures = json_encode($donnees_test['pathologies_assures_principaux']);
$json_beneficiaires = json_encode($donnees_test['pathologies_beneficiaires']);

echo "✅ JSON assurés: " . $json_assures . "<br>";
echo "✅ JSON bénéficiaires: " . $json_beneficiaires . "<br>";

// Test 6: Vérification de la structure des données
echo "<h2>6. Vérification de la Structure des Données</h2>";

if (isset($donnees['pathologies_assures_principaux']) && count($donnees['pathologies_assures_principaux']) > 0) {
    $first_item = $donnees['pathologies_assures_principaux'][0];
    echo "<h3>6.1 Structure pathologies assurés principaux</h3>";
    echo "📋 Propriétés disponibles: " . implode(', ', array_keys((array)$first_item)) . "<br>";

    // Vérifier les propriétés requises
    $required_props = ['libtypat', 'nombre_assures', 'nombre_pathologies'];
    foreach ($required_props as $prop) {
        if (property_exists($first_item, $prop)) {
            echo "✅ Propriété '{$prop}' présente: " . $first_item->$prop . "<br>";
        } else {
            echo "❌ Propriété '{$prop}' manquante<br>";
        }
    }
}

if (isset($donnees['pathologies_beneficiaires']) && count($donnees['pathologies_beneficiaires']) > 0) {
    $first_item = $donnees['pathologies_beneficiaires'][0];
    echo "<h3>6.2 Structure pathologies bénéficiaires</h3>";
    echo "📋 Propriétés disponibles: " . implode(', ', array_keys((array)$first_item)) . "<br>";

    // Vérifier les propriétés requises
    $required_props = ['libfiliation', 'nombre_beneficiaires', 'nombre_pathologies'];
    foreach ($required_props as $prop) {
        if (property_exists($first_item, $prop)) {
            echo "✅ Propriété '{$prop}' présente: " . $first_item->$prop . "<br>";
        } else {
            echo "❌ Propriété '{$prop}' manquante<br>";
        }
    }
}

// Test 7: Résumé et recommandations
echo "<h2>7. Résumé et Recommandations</h2>";

$issues = [];
$successes = [];

// Vérifier les points critiques
if (!isset($donnees['pathologies_assures_principaux']) || count($donnees['pathologies_assures_principaux']) == 0) {
    $issues[] = "Données pathologies assurés principaux manquantes ou vides";
} else {
    $successes[] = "Données pathologies assurés principaux disponibles";
}

if (!isset($donnees['pathologies_beneficiaires']) || count($donnees['pathologies_beneficiaires']) == 0) {
    $issues[] = "Données pathologies bénéficiaires manquantes ou vides";
} else {
    $successes[] = "Données pathologies bénéficiaires disponibles";
}

echo "<h3>7.1 Points positifs</h3>";
if (count($successes) > 0) {
    echo "<ul>";
    foreach ($successes as $success) {
        echo "<li>✅ {$success}</li>";
    }
    echo "</ul>";
} else {
    echo "⚠️ Aucun point positif identifié";
}

echo "<h3>7.2 Problèmes identifiés</h3>";
if (count($issues) > 0) {
    echo "<ul>";
    foreach ($issues as $issue) {
        echo "<li>❌ {$issue}</li>";
    }
    echo "</ul>";
} else {
    echo "✅ Aucun problème identifié";
}

echo "<h3>7.3 Actions recommandées</h3>";
if (count($issues) > 0) {
    echo "<ol>";
    echo "<li>Vérifier que les méthodes du contrôleur retournent des données</li>";
    echo "<li>Vérifier la connexion à la base de données</li>";
    echo "<li>Vérifier que les tables contiennent des données</li>";
    echo "<li>Vérifier les permissions d'accès aux tables</li>";
    echo "</ol>";
} else {
    echo "✅ Toutes les données semblent correctes. Le problème pourrait être dans le JavaScript ou l'affichage HTML.";
}

echo "<hr>";
echo "<p><strong>Note:</strong> Ce test vérifie uniquement la transmission des données côté serveur. Pour les problèmes d'affichage, consultez la console du navigateur.</p>";
?>
