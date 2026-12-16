# API Infractions Formule 1

## Membres du groupe

- Paulo Teixeira
- Yendou-Palou Samuel De Poukn

## Ce qu'on a fait

Une API pour gérer les sanctions d'une saison de Formule 1 : les pénalités en points et les amendes en euros, données aux pilotes ou aux écuries.

| Méthode | URL | Ce que ça fait |
| --- | --- | --- |
| POST | `/api/login` | Se connecter, renvoie un token |
| GET | `/api/ecurie` | Les écuries avec leur moteur et leurs pilotes |
| GET | `/api/pilote/titulaires` | Les pilotes titulaires et leur écurie |
| PATCH | `/api/ecurie/{ecurieId}/pilote/{piloteId}` | Modifier un pilote (prénom, nom, type, date de début) |
| POST | `/api/infraction/add` | Donner une infraction (admin seulement) |
| GET | `/api/infraction` | Lister les infractions, avec les filtres `ecurie`, `pilote` et `date` |

Toutes les routes demandent d'être connecté, sauf `/api/login`.

## Comment on l'a fait

- La base contient cinq tables : moteurs, écuries, pilotes, infractions et utilisateurs.
- Un pilote démarre avec 12 points sur sa licence. Chaque pénalité lui en retire, et à 0 il passe en statut « suspendu ». Ce calcul se trouve dans `src/Service/InfractionService.php`.
- Une écurie a 3 pilotes, dont 2 titulaires au maximum. Si on essaie d'en ajouter un troisième, l'API refuse.
- Une pénalité va de 1 à 12 points. Une infraction vise un pilote ou une écurie, jamais les deux, et contient au moins une pénalité ou une amende.
- Le filtre par écurie renvoie aussi les infractions de ses pilotes.
- Chaque route vérifie les données reçues et répond avec le bon code : 400 si une donnée est fausse, 401 sans token, 403 si on n'est pas admin, 404 si le pilote ou l'écurie n'existe pas.
- Chaque infraction créée laisse une ligne dans `var/log/dev.log`.

## Lancer le projet

Avant de commencer, MySQL doit tourner. Avec MAMP, il suffit de l'ouvrir et de cliquer sur Start.

1. Installer les dépendances :

   ```bash
   composer install
   ```

2. Vérifier la ligne `DATABASE_URL` dans le fichier `.env`. Elle est réglée pour MAMP (utilisateur `root`, mot de passe `root`, port `8889`). Avec un autre MySQL, il faut changer ces trois valeurs.

3. Créer la base et les tables :

   ```bash
   php bin/console doctrine:database:create
   php bin/console doctrine:schema:update --force
   ```

4. Générer les clés qui servent à créer les tokens :

   ```bash
   php bin/console lexik:jwt:generate-keypair
   ```

5. Remplir la base avec les données de test (5 écuries, 15 pilotes, 3 infractions et 2 comptes) :

   ```bash
   php bin/console doctrine:fixtures:load -n
   ```

6. Lancer le serveur :

   ```bash
   symfony server:start -d
   ```

L'API répond sur http://127.0.0.1:8000. Pour arrêter le serveur : `symfony server:stop`.

## Tester

Deux comptes sont créés à l'étape 5 :

| Email | Mot de passe | Droits |
| --- | --- | --- |
| admin@f1.com | admin123 | Tout, y compris donner des infractions |
| user@f1.com | user123 | Consulter et modifier les pilotes |

On se connecte d'abord pour récupérer un token :

```bash
curl -X POST http://127.0.0.1:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"email": "admin@f1.com", "password": "admin123"}'
```

Ce token se met ensuite dans chaque requête, avec l'en-tête `Authorization: Bearer <token>`. Il expire au bout d'une heure : il suffit alors de se reconnecter.

Exemple pour donner 3 points et 5 000 € d'amende à un pilote :

```bash
curl -X POST http://127.0.0.1:8000/api/infraction/add \
  -H "Authorization: Bearer <token admin>" \
  -H "Content-Type: application/json" \
  -d '{"nomCourse": "Grand Prix de Monaco", "description": "Dépassement sous drapeau jaune", "dateInfraction": "2026-05-24", "piloteId": 1, "penalitePoints": 3, "amendeEuros": 5000}'
```

Pour viser une écurie, on remplace `piloteId` par `ecurieId`. Si on n'envoie pas `dateInfraction`, c'est la date du jour qui est prise.

Les id changent chaque fois qu'on recharge les données de test. Le plus simple est de les récupérer avec `GET /api/ecurie` avant de tester.
