-- ================================================================
-- Script de correction des credentials Orange SMS
-- ================================================================
-- Ce script met à jour la configuration du compte Orange SMS
-- pour utiliser OAuth 2.0 (Client ID + Client Secret)
-- ================================================================

-- 1. VÉRIFIER LA CONFIGURATION ACTUELLE
-- ================================================================
SELECT
    id,
    libelle,
    login as 'Client ID (actuel)',
    LEFT(password, 10) as 'Secret (masqué)',
    idsender as 'Sender ID',
    methode,
    base_url
FROM compte_sms
WHERE methode = 6;

-- 2. MISE À JOUR DES CREDENTIALS ORANGE
-- ================================================================
-- ⚠️ IMPORTANT : Remplacez les valeurs ci-dessous par vos VRAIES credentials Orange
-- Obtenez-les sur : https://developer.orange.com/
-- ================================================================

-- Template à personnaliser :
/*
UPDATE compte_sms
SET
    login = 'VOTRE_CLIENT_ID_ORANGE',           -- Ex: 'xW8jK4mP2nL9qR7v'
    password = 'VOTRE_CLIENT_SECRET_ORANGE',    -- Ex: 'aB3cD4eF5gH6iJ7k'
    idsender = 'VOTRE_SENDER_ID',               -- Ex: 'tel:+2250707696592' ou 'SOGEMAD'
    base_url = 'https://api.orange.com/smsmessaging/v1/outbound/'
WHERE methode = 6
  AND libelle LIKE '%ORANGE%';
*/

-- 3. VÉRIFIER LES SERVICES UTILISANT ORANGE
-- ================================================================
SELECT
    s.id,
    s.nom_service as 'Service',
    c.libelle as 'Distributeur',
    c.methode as 'Méthode',
    c.idsender as 'Sender ID'
FROM service_envoi_sms s
JOIN compte_sms c ON s.idcompte = c.id
WHERE c.methode = 6;

-- 4. EXEMPLE DE DONNÉES ATTENDUES
-- ================================================================
-- Après la mise à jour, votre compte Orange doit avoir :
--
-- login (Client ID)     : Votre Client ID depuis le portail Orange Developer
-- password (Secret)     : Votre Client Secret depuis le portail Orange Developer
-- idsender              : tel:+2250XXXXXXXXX OU un nom alphanumétrique (max 11 caractères)
-- base_url              : https://api.orange.com/smsmessaging/v1/outbound/
-- methode               : 6
-- ================================================================

-- 5. NOTES IMPORTANTES
-- ================================================================
-- ✓ Le champ 'login' contient maintenant le Client ID (pas un nom d'utilisateur)
-- ✓ Le champ 'password' contient maintenant le Client Secret (pas un token)
-- ✓ Le token OAuth sera généré automatiquement par la fonction methode_orange()
-- ✓ Chaque envoi SMS génère un nouveau token (valide ~2 heures)
-- ================================================================
