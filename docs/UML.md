# Conception (UML et base de données)

## 1. Cas d'utilisation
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

## 2. Diagramme de classes (principales)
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

## 3. Diagramme de séquence : emprunter un livre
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

## 4. MCD (modèle entité-association)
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

## 5. MLD (modèle relationnel)
- **livres** (<ins>id</ins>, titre, auteur, annee)
- **adherents** (<ins>id</ins>, nom, email)
- **emprunts** (<ins>id</ins>, date_emprunt, date_retour, #livre_id, #adherent_id)
