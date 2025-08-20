# 🔐 User Manager - Système de Gestion des Utilisateurs

Un système complet de gestion des utilisateurs avec authentification sécurisée et contrôle d'accès basé sur les rôles, développé en PHP et MySQL.

---

## 📋 Table des matières

- [Aperçu](#aperçu)
- [Fonctionnalités](#fonctionnalités)
- [Gestion des rôles](#gestion-des-rôles)
- [Installation](#installation)
- [Structure du projet](#structure-du-projet)
- [Base de données](#base-de-données)
- [Sécurité](#sécurité)
- [Guide d'utilisation](#guide-dutilisation)
- [Technologies utilisées](#technologies-utilisées)

---

## 🎯 Aperçu

Ce projet implémente un système CRUD (Create, Read, Update, Delete) moderne pour la gestion des utilisateurs avec un système d'authentification robuste et des permissions granulaires selon le rôle de l'utilisateur.

### ✨ Points forts
- 🔒 Authentification sécurisée avec sessions PHP
- 👥 Système de rôles avec permissions hiérarchiques
- 🎨 Interface moderne et responsive
- 🛡️ Protection contre les vulnérabilités courantes
- 📱 Compatible mobile et desktop

---

## 🚀 Fonctionnalités

### Authentification
- ✅ Connexion/déconnexion sécurisée
- ✅ Gestion des sessions avec timeout automatique
- ✅ Protection contre les accès non autorisés
- ✅ Messages d'erreur informatifs

### Gestion des utilisateurs
- ✅ Affichage de la liste des utilisateurs
- ✅ Ajout de nouveaux utilisateurs
- ✅ Modification des profils utilisateurs
- ✅ Suppression d'utilisateurs
- ✅ Recherche et filtrage

### Interface utilisateur
- ✅ Design responsive Bootstrap 5
- ✅ Icônes Bootstrap Icons
- ✅ Alertes et notifications
- ✅ Navigation intuitive

---

## 👑 Gestion des rôles

Le système supporte une hiérarchie de 4 rôles avec des permissions spécifiques :

### 🔴 Admin (Administrateur)
**Permissions complètes :**
- Voir tous les utilisateurs
- Ajouter de nouveaux utilisateurs
- Modifier tous les profils utilisateurs
- Supprimer des utilisateurs (sauf son propre compte)
- Changer les rôles des utilisateurs

### 🟡 Editor (Éditeur)
**Permissions limitées :**
- Voir la liste complète des utilisateurs
- Modifier uniquement son propre profil
- Pas de droits d'ajout ou suppression

### 🔵 Author (Auteur) 
**Permissions similaires à Editor :**
- Voir la liste complète des utilisateurs
- Modifier uniquement son propre profil
- Pas de droits d'ajout ou suppression

### ⚫ Guest (Invité)
**Accès minimal :**
- Voir et modifier uniquement son propre profil
- Aucune visibilité sur les autres utilisateurs

### 📊 Tableau des permissions

| Action | Admin | Editor | Author | Guest |
|--------|:-----:|:------:|:------:|:-----:|
| **Voir tous les utilisateurs** | ✅ | ✅ | ✅ | ❌ |
| **Voir son profil** | ✅ | ✅ | ✅ | ✅ |
| **Ajouter des utilisateurs** | ✅ | ❌ | ❌ | ❌ |
| **Modifier tous les utilisateurs** | ✅ | ❌ | ❌ | ❌ |
| **Modifier son profil** | ✅ | ✅ | ✅ | ✅ |
| **Supprimer des utilisateurs** | ✅ | ❌ | ❌ | ❌ |
| **Changer les rôles** | ✅ | ❌ | ❌ | ❌ |

---

## 🛠️ Installation

### Prérequis
- **Serveur web** (Apache/Nginx)
- **PHP 7.4+**
- **MySQL 5.7+** ou **MariaDB**
- **Extension PHP PDO**

### Étapes d'installation

1. **Cloner le projet**
   ```bash
   git clone [url-du-projet]
   cd user-manager
   ```

2. **Créer la base de données**
   ```sql
   CREATE DATABASE bdcc CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

3. **Créer la table utilisateurs**
   ```sql
   USE bdcc;
   
   CREATE TABLE users (
       id INT AUTO_INCREMENT PRIMARY KEY,
       email VARCHAR(255) NOT NULL UNIQUE,
       password VARCHAR(255) NOT NULL,
       role ENUM('admin', 'editor', 'author', 'guest') DEFAULT 'guest',
       created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
       updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
   );
   ```

4. **Créer un utilisateur administrateur**
   ```sql
   INSERT INTO users (email, password, role) 
   VALUES ('admin@example.com', MD5('admin123'), 'admin');
   ```

5. **Configurer la base de données**
   Éditer le fichier `config/db.php` si nécessaire.

6. **Accéder à l'application**
   Ouvrir `login.php` dans votre navigateur et utiliser les identifiants admin.

---

## 📁 Structure du projet

```
📦 user-manager/
├── 📄 index.php              # Page principale - Liste des utilisateurs
├── 📄 login.php              # Page de connexion
├── 📄 logout.php             # Script de déconnexion
├── 📄 add.php                # Ajout d'un utilisateur
├── 📄 edit.php               # Modification d'un utilisateur  
├── 📄 save.php               # Sauvegarde des modifications
├── 📄 del.php                # Suppression d'un utilisateur
├── 📄 auth.php               # Système d'authentification
├── 📄 access_denied.php      # Page d'accès refusé
├── 📄 README.md              # Documentation
├── 📁 config/
│   └── 📄 db.php             # Configuration base de données
└── 📁 utils/
    └── 📄 tools.php          # Fonctions utilitaires
```

---

## 🗃️ Base de données

### Table `users`
| Champ | Type | Description |
|-------|------|-------------|
| `id` | INT AUTO_INCREMENT | Identifiant unique |
| `email` | VARCHAR(255) | Adresse email (unique) |
| `password` | VARCHAR(255) | Mot de passe haché |
| `role` | ENUM | Rôle utilisateur |
| `created_at` | TIMESTAMP | Date de création |
| `updated_at` | TIMESTAMP | Dernière modification |

### Exemple de données
```sql
-- Utilisateur administrateur
INSERT INTO users (email, password, role) 
VALUES ('admin@example.com', MD5('admin123'), 'admin');

-- Utilisateur éditeur
INSERT INTO users (email, password, role) 
VALUES ('editor@example.com', MD5('editor123'), 'editor');

-- Utilisateur invité
INSERT INTO users (email, password, role) 
VALUES ('guest@example.com', MD5('guest123'), 'guest');
```

---

## 🔐 Sécurité

### Mesures de protection implémentées

- **🛡️ Protection contre l'injection SQL** : Utilisation de requêtes préparées PDO
- **🔒 Hachage des mots de passe** : Chiffrement MD5 des mots de passe
- **🚫 Contrôle d'accès** : Vérification des permissions pour chaque action
- **👤 Gestion des sessions** : Sessions PHP sécurisées avec nettoyage
- **✅ Validation des données** : Validation et échappement des entrées utilisateur
- **⚠️ Messages d'erreur** : Gestion des erreurs sans exposition d'informations sensibles

### Bonnes pratiques appliquées

- Validation côté serveur obligatoire
- Échappement HTML pour l'affichage
- Redirection après actions POST
- Messages d'erreur génériques
- Timeout automatique des sessions

---

## 📚 Guide d'utilisation

### 1. Connexion
- Accéder à `login.php`
- Saisir email et mot de passe
- Le système redirige selon les permissions

### 2. Navigation
- **Administrateur** : Accès complet à toutes les fonctionnalités
- **Editor/Author** : Vue liste + modification profil personnel
- **Guest** : Accès limité au profil personnel

### 3. Gestion des utilisateurs
- **Ajouter** : Bouton "Ajouter utilisateur" (Admin uniquement)
- **Modifier** : Clic sur l'icône crayon
- **Supprimer** : Clic sur l'icône poubelle (Admin uniquement)

### 4. Sécurité
- Déconnexion automatique après inactivité
- Messages de confirmation pour actions critiques
- Validation en temps réel des formulaires

---

## 💻 Technologies utilisées

### Backend
- **PHP 7.4+** - Langage serveur
- **MySQL/MariaDB** - Base de données relationnelle  
- **PDO** - Interface d'accès aux données

### Frontend
- **HTML5** - Structure des pages
- **CSS3** - Styles personnalisés
- **Bootstrap 5.3** - Framework CSS responsive
- **Bootstrap Icons** - Bibliothèque d'icônes
- **JavaScript** - Interactions côté client

### Sécurité
- **Sessions PHP** - Gestion de l'authentification
- **PDO Prepared Statements** - Protection contre l'injection SQL
- **MD5 Hashing** - Chiffrement des mots de passe
- **CSRF Protection** - Protection contre les attaques CSRF

---

## 🔧 Configuration avancée

### Variables d'environnement
```php
// config/db.php
define('DB_HOST', 'localhost');
define('DB_NAME', 'bdcc');
define('DB_USER', 'root');
define('DB_PASS', '');
```

### Personnalisation des rôles
Les permissions peuvent être modifiées dans le fichier `auth.php` dans la fonction `hasPermission()`.

---

## 📝 Notes importantes

- Les mots de passe sont hachés avec MD5 (prévoir migration vers bcrypt pour production)
- Les sessions expirent à la fermeture du navigateur
- La suppression d'utilisateurs est définitive (prévoir corbeille si nécessaire)
- Compatible avec PHP 7.4+ et MySQL 5.7+

---

## 👨‍💻 Développement

Ce projet a été développé dans le cadre d'un TP universitaire sur la sécurisation des applications web et la gestion des permissions utilisateurs.