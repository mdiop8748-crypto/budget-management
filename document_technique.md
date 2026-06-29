# DOCUMENT TECHNIQUE - PILOTAGE BUDGÉTAIRE

## 1. Architecture du projet

L'application suit une architecture MVC simplifiée :
- **Models** : Requêtes SQL
- **Views** : Affichage HTML/PHP
- **Controllers** : Logique métier

### Structure des dossiers

---

## 2. Modèle de données

### Liste des tables

| Table | Description |
|-------|-------------|
| `utilisateurs` | Utilisateurs (4 rôles) |
| `centres` | Centres de responsabilité |
| `budgets` | Budgets prévisionnels |
| `realisations` | Réalisations mensuelles |
| `workflow_validation` | Suivi du workflow |
| `audit_logs` | Journal d'audit |

### Relations entre les tables


---

## 3. Technologies utilisées

| Technologie | Utilisation |
|-------------|-------------|
| XAMPP | Serveur local |
| PHP 8+ | Backend |
| MySQL | Base de données |
| Bootstrap 5 | Interface |
| Chart.js | Graphiques |
| FPDF | Export PDF |

---

## 4. Sécurité

- Mots de passe : Hachage avec `password_hash()`
- Injections SQL : Requêtes préparées PDO
- XSS : Échappement avec `htmlspecialchars()`
- Sessions : `session_start()` sur chaque page

---

## 5. Workflow de validation

---

## 6. Conventions de code

- PHP : `nom_fichier.php`, `$nom_variable`, `nomFonction()`
- SQL : `noms_en_minuscules`, `nom_champ`
- HTML/CSS : `nom-classe`, Bootstrap 5

---

## 7. Auteur

- **Étudiant :** Mouhamadou Rassoul DIOP,Mamadou Lamine DIENG,Papa moussa DIACK,Bara Diallo
- **Formateur :** M. Ousmane LY
- **Module :** DESCAF 1
- **Année :** 2025-2026
