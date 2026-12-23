# 📚 Gestion de bibliothèque

Application web de gestion de bibliothèque, développée en **PHP orienté objet** avec une architecture **MVC**.

## Aperçu
### Accueil
![Accueil](Captures/accueil.png)

### Livres
![Livres](Captures/livres.png)

### Adhérents
![Adhérents](Captures/adherents.png)

### Emprunts
![Emprunts](Captures/emprunts.png)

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
Captures/       captures d'écran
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

## Conception

### 1. Cas d'utilisation
```mermaid
flowchart LR
    B([Bibliothécaire])
    B --> U1(Gérer les livres)
    B --> U2(Gérer les adhérents)
    B --> U3(Enregistrer un emprunt)
    B --> U4(Enregistrer un retour)
    B --> U5(Rechercher un livre)
    B --> U6(Consulter le tableau de bord)
```

### 2. Diagramme de classes (principales)
```mermaid
classDiagram
    class Model {
        <<abstract>>
        #PDO db
        #query(sql, params)
    }
    class Livre {
        +all(recherche)
        +find(id)
        +create(titre, auteur, annee)
        +update(id, titre, auteur, annee)
        +delete(id)
    }
    class Adherent {
        +all()
        +emailExiste(email)
        +create(nom, email)
        +delete(id)
    }
    class Emprunt {
        +all()
        +emprunter(livreId, adherentId)
        +rendre(id)
        +nombreEnCours()
    }
    class Controller {
        <<abstract>>
        #render(vue, donnees)
        #redirect(page, message, type)
        #input(nom)
    }
    Model <|-- Livre
    Model <|-- Adherent
    Model <|-- Emprunt
    Controller <|-- AccueilController
    Controller <|-- LivreController
    Controller <|-- AdherentController
    Controller <|-- EmpruntController
    LivreController --> Livre
    AdherentController --> Adherent
    EmpruntController --> Emprunt
```

### 3. Diagramme de séquence : emprunter un livre
```mermaid
sequenceDiagram
    actor B as Bibliothécaire
    participant V as Vue
    participant C as EmpruntController
    participant M as Emprunt (modèle)
    participant DB as MySQL
    B->>V: choisit un livre et un adhérent
    V->>C: POST enregistrer
    C->>M: emprunter(livreId, adherentId)
    M->>DB: le livre est-il disponible ?
    alt disponible
        M->>DB: INSERT emprunt
        M-->>C: true
        C-->>B: « Emprunt enregistré »
    else déjà emprunté
        M-->>C: false
        C-->>B: « Emprunt impossible »
    end
```

### 4. MCD (modèle entité-association)
```mermaid
erDiagram
    ADHERENT ||--o{ EMPRUNT : effectue
    LIVRE ||--o{ EMPRUNT : concerne
    ADHERENT {
        int id PK
        string nom
        string email UK
    }
    LIVRE {
        int id PK
        string titre
        string auteur
        int annee
    }
    EMPRUNT {
        int id PK
        date date_emprunt
        date date_retour
    }
```

### 5. MLD (modèle relationnel)
- **livres** (<ins>id</ins>, titre, auteur, annee)
- **adherents** (<ins>id</ins>, nom, email)
- **emprunts** (<ins>id</ins>, date_emprunt, date_retour, #livre_id, #adherent_id)

## Limites et améliorations possibles
- Pas d'authentification : l'application est prévue pour un usage local
- Un seul exemplaire par livre
- Ajouter les dates limites et la détection des retards
