# 🎯 COMMENT ACCÉDER AU SYSTÈME SMS

## Pour les utilisateurs (le plus simple)

### 🖥️ Interface Web

**Étape 1 :** Ouvrez votre navigateur

**Étape 2 :** Allez sur : `http://votre-domaine.com/admin/services-sms`

**Ou depuis le tableau de bord :**
1. Menu **Paramètres Divers**
2. Cliquez sur la carte **"Services SMS - Par service"** (violette)

### Ce que vous pouvez faire :
- ✅ Voir tous vos services SMS
- ✅ Changer le distributeur d'un service (en 2 clics)
- ✅ Tester l'envoi d'un SMS
- ✅ Créer un nouveau service

---

## Pour les développeurs

### 💻 Dans votre code PHP

```php
// Simple et direct
envoyer_sms_par_service('prise_en_charge', '0707696592', 'Votre message');
```

### 🔌 Via l'API REST

```bash
# Lister les services
curl http://localhost/service-sms/list

# Changer le distributeur
curl -X POST http://localhost/service-sms/changer-distributeur \
  -H "Content-Type: application/json" \
  -d '{"service_nom": "prise_en_charge", "id_compte": 2}'
```

### 🗄️ Directement en base de données

```sql
-- Changer le distributeur sans toucher au code
UPDATE service_envoi_sms 
SET idcompte = 2 
WHERE nom_service = 'prise_en_charge';
```

---

## 📱 Accès rapide

| Vous êtes... | Utilisez... | URL/Commande |
|--------------|-------------|--------------|
| **Utilisateur** | Interface Web | `/admin/services-sms` |
| **Développeur** | Code PHP | `envoyer_sms_par_service(...)` |
| **Admin Système** | Base de données | `UPDATE service_envoi_sms...` |

---

## 🆘 Besoin d'aide ?

- **Guide complet :** Voir [ACCES_SMS_SERVICE.md](ACCES_SMS_SERVICE.md)
- **Version HTML :** Ouvrir [guide-acces-sms.html](public/guide-acces-sms.html)
- **Support technique :** Consulter les logs `storage/logs/laravel.log`

---

**C'est tout ! Profitez du système 🚀**
