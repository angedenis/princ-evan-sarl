# Test API familles-search (Select2)

Utilisez ce script pour tester rapidement l’API Laravel /api/familles-search sans passer par l’interface.

## Exemple d’appel avec curl

```bash
curl -G "http://localhost:8000/api/familles-search" --data-urlencode "q=AB" -H "Accept: application/json"
```

- Remplacez `localhost:8000` par l’URL de votre serveur Laravel si besoin.
- Modifiez la valeur de `q` pour tester différents termes.

## Résultat attendu

- Un tableau JSON de familles filtrées, chaque objet contenant `numfam` et `nomassure`.

## Dépannage
- Si vous obtenez une erreur 404, vérifiez la route dans routes/api.php.
- Si vous obtenez une erreur 500, vérifiez la table SQL utilisée dans le contrôleur FamilleSearchController.
- Si le tableau est vide, essayez un autre terme ou vérifiez la présence de données dans la table.

---

Pour tester en JS (console navigateur) :

```js
fetch('/api/familles-search?q=AB')
  .then(r => r.json())
  .then(console.log)
```

---

Pour toute erreur, vérifiez le log Laravel (storage/logs/laravel.log).
