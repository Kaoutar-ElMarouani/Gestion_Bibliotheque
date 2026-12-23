# 📚 Gestion de bibliothèque

Application web de gestion de bibliothèque, développée en **PHP orienté objet** avec une architecture **MVC**.

## Aperçu de l'application
### Tableau de bord
![Tableau de bord](captures/accueil.png)

### Livres
![Livres](captures/livres.png)

### Adhérents
![Adhérents](captures/adherents.png)

### Emprunts
![Emprunts](captures/emprunts.png)

## Fonctionnalités
- Ajouter, modifier, supprimer et rechercher des livres
- Ajouter et supprimer des adhérents
- Enregistrer les emprunts et les retours
- Voir la disponibilité de chaque livre et un tableau de bord

## Technologies
PHP 8 (POO, MVC) · MySQL · PDO · Composer (autoload PSR-4) · HTML / CSS · UML

## Structure du projet
```
app/
  Core/         classes de base (connexion, modèle, contrôleur)
  Models/       accès aux données
  Controllers/  logique de chaque page
  Views/        pages HTML
config/         paramètres de connexion
database/       script SQL
docs/           diagrammes UML, MCD et MLD
captures/       captures d'écran
public/         point d'entrée (index.php) et CSS
```

## Installation avec WampServer
Prérequis : WampServer (PHP 8.1 ou plus) et Composer.
1. Placer le projet dans `C:\wamp64\www\Gestion_Bibliotheque`
2. Importer `database/schema.sql` dans phpMyAdmin
3. Dans le dossier du projet, lancer `composer install`
4. Ouvrir http://localhost/Gestion_Bibliotheque/public/

Si la connexion échoue, vérifier le port et le mot de passe dans `config/config.php`
(WampServer peut utiliser le port 3306 pour MariaDB et un autre pour MySQL).

## Sécurité
- Requêtes préparées (injections SQL)
- Échappement de l'affichage (XSS)
- Jeton CSRF sur les formulaires
- Validation côté serveur

## Diagrammes UML
### Cas d'utilisation
![Cas d'utilisation](docs/cas_utilisation.png)

### Classes
![Classes](docs/classes.png)

### Séquence : emprunter un livre
![Séquence](docs/sequence_emprunt.png)

## Limites et améliorations possibles
- Pas d'authentification : l'application est prévue pour un usage local
- Un seul exemplaire par livre
- Ajouter les dates limites et la détection des retards
