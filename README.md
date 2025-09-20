# 🎓 Plateforme Web – Centre d'Informatique et de Formation

Projet Laravel pour un **centre de formation** spécialisé en informatique, comptabilité, langues (anglais & français) et programmation.  
Le site permet la gestion des cours, l'inscription des étudiants et la communication avec l'administration via une interface moderne et intuitive.

---

## 🚀 Fonctionnalités principales

### Côté public (Frontend)
- 🏠 **Page d’accueil** : présentation du centre, photos/vidéo, liens rapides.
- 📚 **Cours** : liste des formations avec catégories (Informatique, Comptabilité, Langues, Programmation).
- 📝 **Inscription** : formulaire en ligne (nom, téléphone, cours choisi…).
- ℹ **À propos** : informations sur le centre et l’équipe.
- ✉ **Contact** : formulaire + coordonnées + carte.

### Côté administration (Backend)
- Connexion sécurisée via `/admin/login`.
- Tableau de bord avec statistiques (nombre de cours, inscriptions, messages).
- Gestion des cours : ajout, modification, suppression, image, catégorie.
- Gestion des inscriptions : voir détails, exporter.
- Gestion des messages : lecture, archivage, suppression.

---

## ⚙️ Technologies utilisées
- **Backend** : Laravel 10/11 (PHP)
- **Frontend** : Blade + Bootstrap ou TailwindCSS
- **Base de données** : MySQL
- **Authentification** : Laravel Breeze / Jetstream
- **Stockage des fichiers** : Laravel Storage (images des cours)

---

## 🗂 Schéma de la base de données
- **admins** : id, name, email, password, timestamps  
- **courses** : id, title, description, price, hours, category, image, timestamps  
- **registrations** : id, student_name, phone, course_id, note, timestamps  
- **messages** : id, name, email, subject, message, timestamps  

---

## 📦 Architecture du projet
