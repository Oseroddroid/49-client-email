# Fiches de révision — Client e-mail (PHP 8)

## Fiche 1 — Le langage en 10 lignes
- PHP 8 : langage serveur pensé pour le web, ici sans framework.
- Fichier unique à lire : `public/index.php`.
- Port d'écoute : `6049`.
- Persistance : `data/items.json`.

## Fiche 2 — Les verbes HTTP
| Verbe | URL | Rôle |
| --- | --- | --- |
| GET | `/api/sante` | Vérifier que le serveur répond |
| GET | `/api/items` | Lister les éléments |
| POST | `/api/items` | Créer un élément |
| DELETE | `/api/items/{id}` | Supprimer un élément |

## Fiche 3 — Codes de retour
- `200 OK` : lecture réussie.
- `201 Created` : élément ajouté.
- `400 Bad Request` : corps JSON invalide.
- `404 Not Found` : identifiant inconnu.

## Fiche 4 — Stockage
Le fichier `data/items.json` est créé automatiquement. Le supprimer remet
l'application à zéro avec son jeu de démonstration.

## Fiche 5 — Erreurs fréquentes
1. « runtime introuvable » → lance la commande indiquée par `start.ps1`.
2. « port déjà utilisé » → ferme l'autre serveur ou change `6049`.
3. « JSON invalide » → le corps POST doit être du JSON et l'en-tête
   `Content-Type: application/json` doit être présent.

## Fiche 6 — Vocabulaire à connaître
API REST, endpoint, verbe HTTP, statut, CORS, persistance, sérialisation,
désérialisation, identifiant auto-incrémenté, serveur intégré.
