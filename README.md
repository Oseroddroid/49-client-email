# Client e-mail — Projet 49

Application complète écrite en français, inspirée du dépôt [CleverProgrammers/gmail-clone](https://github.com/CleverProgrammers/gmail-clone) mais avec un code original.

## Démarrage

```powershell
cd "C:\Users\hp Zbook 15 G5\Documents\99projet\49-client-email"
node server.js
```

Ouvre `http://localhost:6049`. Les données sont créées automatiquement dans `data/items.json` avec 5 exemples.

## Structure

```text
49-client-email/
├── README.md
├── start.ps1 / status.ps1
├── server.js
├── src/
│   ├── app.js
│   ├── config/db.js
│   ├── models/Item.js
│   ├── controllers/itemController.js
│   ├── routes/itemRoutes.js
│   ├── middleware/errorMiddleware.js
│   └── utils/seed.js
├── public/ (index.html, style.css, app.js)
└── docs/ (GUIDE, FICHES, RECONSTRUCTION, EXAMEN, CORRIGE, ORAL)
```

## API

| Méthode | URL | Action |
|---|---|---|
| GET | `/api/client-email` | Lister (et `?q=` pour chercher) |
| POST | `/api/client-email` | Créer |
| PUT | `/api/client-email/:id` | Modifier |
| DELETE | `/api/client-email/:id` | Supprimer |
| GET | `/api/sante` | Vérification |

## Documentation

Commence par `docs/FICHES.md`, puis `docs/GUIDE.md`. Passe `docs/EXAMEN.md` (noté /40) avant d'ouvrir `docs/CORRIGE.md`.
