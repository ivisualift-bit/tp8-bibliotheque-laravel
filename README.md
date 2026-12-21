# Gestion d'une bibliothèque — API REST Laravel + interface Web

TP de synthèse 8 — Licence Développement Web Full Stack et DevOps (FST Marrakech, 2026/2027).

| Dossier | Contenu |
|---|---|
| `backend/` | API REST Laravel (PHP, Eloquent, MariaDB) |
| `frontend/` | Interface Web (HTML, Bootstrap 5, JavaScript `fetch()`) |
| `postman/` | Collection Postman des scénarios de test |

Le frontend ne touche jamais à la base de données : il passe uniquement par l'API.

## Prérequis

- PHP 8.2 à 8.5 (Laravel 12), Composer — le PHP de XAMPP convient
- MariaDB (XAMPP par exemple) et phpMyAdmin
- VS Code avec l'extension Live Server (ou tout autre serveur HTTP statique)
- Postman

## 1. Lancer le backend

```bash
cd backend
composer install
cp .env.example .env          # Windows : copy .env.example .env
php artisan key:generate
```

Créer la base `bibliotheque` dans phpMyAdmin (interclassement `utf8mb4_unicode_ci`), puis vérifier dans `.env` :

```
DB_CONNECTION=mariadb
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bibliotheque
DB_USERNAME=root
DB_PASSWORD=
```

```bash
php artisan migrate
php artisan serve             # http://127.0.0.1:8000
```

Ajouter deux livres de test avec Tinker (`php artisan tinker`) :

```php
App\Models\Livre::create(['titre' => 'Le Petit Prince', 'auteur' => 'Antoine de Saint-Exupéry', 'prix' => 45.50, 'quantite' => 12]);
App\Models\Livre::create(['titre' => "L'Alchimiste", 'auteur' => 'Paulo Coelho', 'prix' => 60, 'quantite' => 8]);
App\Models\Livre::all();
```

## 2. Lancer le frontend

Ouvrir le dossier `frontend` dans VS Code, clic droit sur `index.html` puis **Open with Live Server**
(adresse `http://127.0.0.1:5500`).

L'adresse de l'API est définie en haut de `frontend/js/api.js` (`API_URL`).
Les origines autorisées par CORS sont dans `backend/config/cors.php`
(`http://127.0.0.1:5500` et `http://localhost:5500`). Après une modification :
`php artisan config:clear`, puis relancer `php artisan serve`.

## 3. Tester avec Postman

Importer `postman/TP8-Bibliotheque.postman_collection.json`, puis lancer la collection
(**Run collection**) dans l'ordre. La variable `livreId` est remplie automatiquement
après la création du livre.

## Points d'accès de l'API

Toutes les requêtes envoient `Accept: application/json` (et `Content-Type: application/json` avec un corps).

| Méthode | URL | Action | Statuts |
|---|---|---|---|
| GET | `/api/livres` | Catalogue complet | 200 |
| GET | `/api/livres/{id}` | Un livre | 200, 404 |
| POST | `/api/livres` | Ajouter un livre | 201, 422 |
| PUT | `/api/livres/{id}` | Modification complète (tous les champs) | 200, 404, 422 |
| PATCH | `/api/livres/{id}` | Modification partielle (champs transmis) | 200, 404, 422 |
| DELETE | `/api/livres/{id}` | Supprimer un livre | 200, 404 |

Règles de validation : `titre` (texte non vide, 255 caractères max), `auteur` (texte non vide,
150 max), `prix` (nombre ≥ 0, 2 décimales max), `quantite` (entier ≥ 0). La valeur 0 est acceptée.

Exemple de réponse :

```json
{
  "data": { "id": 3, "titre": "Clean Code", "auteur": "Robert C. Martin", "prix": 350.75, "quantite": 5 },
  "message": "Livre ajouté avec succès."
}
```

Exemple d'erreur de validation (422) :

```json
{
  "message": "Les données envoyées sont invalides.",
  "errors": { "titre": ["Le champ titre est obligatoire."], "prix": ["Le prix doit être positif ou nul."] }
}
```

## Organisation du backend

```
backend/app/
├── Http/Controllers/Api/LivreController.php   reçoit la requête, appelle le service, renvoie la réponse
├── Http/Requests/StoreLivreRequest.php         validation de l'ajout (et règles communes)
├── Http/Requests/UpdateLivreRequest.php        validation PUT (tout requis) / PATCH (champs transmis)
├── Http/Resources/LivreResource.php            représentation JSON d'un livre
├── Http/Middleware/JsonUnicode.php             accents lisibles dans le JSON
├── DTO/LivreData.php                           transport des données validées vers le service
├── Services/LivreService.php                   logique métier et accès aux données (Eloquent)
└── Models/Livre.php                            modèle Eloquent de la table livres
backend/routes/api.php                          Route::apiResource('livres', ...)
backend/bootstrap/app.php                       réponses 404 JSON
```

Le fichier `.env` n'est pas versionné (voir `backend/.gitignore`).
