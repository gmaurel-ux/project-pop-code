# POP CODE
Jeu : retrouver 27 langages cachés dans une image. PHP 8.1+ / MySQL (back + API JSON) · JavaScript (front).

## Installation
1. `composer install` (installe symfony/yaml)
2. Adapter `config.php`, puis `mysql -u root -p < sql/schema.sql`
3. `php bin/create_admin.php admin admin123` (compte de test : à changer avant la mise en ligne)
4. `php bin/import.php` (ou bouton dans le back office) : télécharge Linguist et importe les 27 langages ; relançable sans doublon
5. `php -S localhost:8000 -t public`
6. Ajouter `public/img/jeu.jpg` (image du jeu), `public/img/fond.jpg` et les logos `public/img/logos/<slug>.svg` (`csharp`, `cpp`, `html`…)

Jeu : `/` · Back office : `/admin/`

## API (JSON)
- `GET /api/index.php?route=languages` : langages actifs
- `GET /api/index.php?route=language&name=c%23` : un langage (404 JSON si inconnu)
