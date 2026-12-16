<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Configuration des performances de base de données
    |--------------------------------------------------------------------------
    |
    | Ce fichier contient les paramètres d'optimisation pour améliorer
    | les performances des requêtes d'état client
    |
    */

    'etat_client' => [
        // Limite par défaut pour l'aperçu
        'preview_limit' => env('ETAT_CLIENT_PREVIEW_LIMIT', 50),

        // Limite pour le rapport complet
        'full_report_limit' => env('ETAT_CLIENT_FULL_LIMIT', 1000),

        // Timeout en secondes pour la génération du rapport
        'timeout_seconds' => env('ETAT_CLIENT_TIMEOUT', 120),

        // Nombre de mois à réduire en mode aperçu
        'preview_months_reduction' => env('ETAT_CLIENT_PREVIEW_MONTHS', 3),

        // Utiliser les requêtes optimisées
        'use_optimized_queries' => env('ETAT_CLIENT_USE_OPTIMIZED', true),

        // Cache des résultats en secondes
        'cache_duration' => env('ETAT_CLIENT_CACHE_DURATION', 300),
    ],

    'query_optimization' => [
        // Forcer l'utilisation des index
        'force_index_hints' => env('FORCE_INDEX_HINTS', true),

        // Limite de lignes par défaut
        'default_row_limit' => env('DEFAULT_ROW_LIMIT', 100),

        // Utiliser des requêtes préparées
        'use_prepared_statements' => env('USE_PREPARED_STATEMENTS', true),
    ],
];
