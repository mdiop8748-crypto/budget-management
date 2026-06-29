# 📊 Pilotage Budgétaire - budget-management

## Présentation
Plateforme web de pilotage budgétaire avec analyse des écarts en temps réel.
Projet réalisé dans le cadre du module DESCAF 1.

## Stack Technique
- XAMPP (Apache + MySQL + PHP 8+)
- HTML5, CSS3, JavaScript
- Bootstrap 5
- Chart.js
- FPDF

## Installation

### 1. Prérequis
- XAMPP installé (Apache + MySQL + PHP)
- PHP 8.0 ou supérieur

### 2. Installation
1. Copier le dossier `budget-management` dans `C:\xampp\htdocs\`
2. Démarrer Apache et MySQL dans le panneau XAMPP
3. Ouvrir PhpMyAdmin : `http://localhost/phpmyadmin/`
4. Créer une base de données nommée `budget_db`
5. Importer le fichier `database.sql` fourni
6. L'application est prête à l'emploi

### 3. Accès à l'application

## Comptes de démonstration

| Rôle | Email | Mot de passe |
|------|-------|--------------|
| Administrateur | admin@budget.com | password123 |
| Contrôleur de gestion | controleur@budget.com | password123 |
| Direction | direction@budget.com | password123 |
| Responsable centre | resp.commercial@budget.com | password123 |

## Fonctionnalités principales
- Authentification sécurisée avec 4 rôles différents
- Gestion des centres de responsabilité (CRUD)
- Gestion des budgets avec workflow (Brouillon → Soumis → Validé → Approuvé)
- Saisie des réalisations mensuelles
- Analyse des écarts avec graphiques dynamiques (Chart.js)
- Export PDF du rapport d'analyse
- Export CSV des données
- Journal d'audit horodaté
- Interface responsive (Bootstrap 5)

## Structure du projet

## Workflow de validation
1. **Brouillon** → Le responsable crée le budget
2. **Soumis** → Le responsable soumet le budget
3. **Validé** → Le contrôleur valide le budget
4. **Approuvé** → La direction approuve le budget

## Auteur
- **Étudiant :** Mouhamadou Rassoul DIOP,Mamadou Lamine DIENG,Papa moussa DIACK,Bara Diallo
- **Formateur :** M. Ousmane LY
- **Module :** DESCAF 1
- **Année universitaire :** 2025-2026
