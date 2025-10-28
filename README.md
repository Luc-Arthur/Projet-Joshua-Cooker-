

# 🧑‍🍳 **Joshua Cooker — Expérience Digitale Culinaire**

![Bannière du Projet Joshua Cooker](https://example.com/path/to/your/banner.jpg)
*Une vitrine immersive au croisement de la gastronomie et du design numérique.*

---

## 🚀 À Propos du Projet

Le projet **Joshua Cooker** est la création d’une **plateforme web sur mesure** pour l’artiste culinaire **Joshua Cooker**, alliant **portfolio artistique**, **blog de recettes**, et **agenda d’événements**.

L’objectif : offrir une **expérience digitale haut de gamme**, à la fois esthétique, fluide et totalement autonome.
Grâce à un **back-office personnalisé**, Joshua peut gérer ses recettes, événements et galeries sans assistance technique.

> 🥇 Une interface pensée comme une œuvre : élégante, narrative et vivante.

---

## 🛠️ Stack Technologique

Ce projet repose sur le **TALL Stack**, enrichi d’outils modernes pour une expérience immersive et performante.

| Domaine                        | Outils / Technologies                                                             |
| ------------------------------ | --------------------------------------------------------------------------------- |
| **Framework Principal**        | [Laravel 12](https://laravel.com/) (PHP 8.2+)                                     |
| **Interface Utilisateur (UI)** | [Tailwind CSS 3](https://tailwindcss.com/)                                        |
| **Composants Dynamiques**      | [Livewire 3](https://livewire.laravel.com/), [Alpine.js 3](https://alpinejs.dev/) |
| **Animations Narratives**      | [GSAP](https://greensock.com/gsap/)                                               |
| **Base de Données**            | MySQL                                                                             |
| **Environnement Dev**          | Laravel Herd / Valet                                                              |
| **Compilation d’Assets**       | [Vite](https://vitejs.dev/)                                                       |

> 🧩 Architecture modulaire, composants réutilisables, et performances optimisées pour une navigation instantanée.

---

## ✨ Fonctionnalités Clés

### 🎨 Partie Publique (Frontend)

* **Design sur mesure :** thème sombre, typographie raffinée et hiérarchie visuelle élégante.
* **Animations immersives :** séquence d’introduction, effets au scroll, et transitions GSAP pour chaque section.
* **Page "À propos de Joshua" :** biographie narrative + galerie interactive avec système de "likes".
* **Listing de recettes :** filtres Livewire dynamiques, transitions douces et effets visuels au survol.
* **Gestion des événements :** pages détaillées avec galeries photo et système de tri entre événements passés et à venir.
* **Navigation intelligente :** barre auto-masquante et menu overlay immersif sur mobile.

### ⚙️ Espace d’Administration (Backend)

* **Dashboard sur mesure :** tableau de bord sombre avec statistiques et raccourcis intelligents.
* **CRUDs avancés :**

  * Gestion complète des **Recettes**, **Événements**, **Biographie** et **Bibliographie**.
  * Téléversement d’images, gestion de galeries et aperçu en temps réel.
* **Autonomie totale du client :** aucun besoin d’intervention développeur pour publier ou modifier du contenu.

---

## 🧭 Architecture & Expérience

* **Organisation en composants Blade + Livewire**, pour un code clair et modulaire.
* **Animations scénarisées GSAP** : apparitions séquentielles, effets de parallaxe et transitions de page fluides.
* **Optimisation UX/UI :**

  * Labels flottants et formulaires glassmorphism.
  * État “loading” animé sur les boutons (`wire:loading`).
  * Messages de succès stylisés avec transitions.

---

## 🚀 Démarrage Rapide

### 🔧 Prérequis

* PHP 8.2+
* Composer
* Node.js + npm
* Base de données MySQL locale

### 1️⃣ Cloner le Projet

```bash
git clone https://github.com/votre-nom/joshua-cooker.git
cd joshua-cooker
```

### 2️⃣ Installer les Dépendances

```bash
composer install
npm install
```

### 3️⃣ Configuration Environnement

```bash
cp .env.example .env
php artisan key:generate
```

### 4️⃣ Configurer la Base de Données

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=joshua_cooker_db
DB_USERNAME=root
DB_PASSWORD=
```

Créez la base `joshua_cooker_db` dans votre gestionnaire préféré.

### 5️⃣ Migrations & Liens

```bash
php artisan migrate
php artisan storage:link
```

### 6️⃣ Lancer le Projet

```bash
# Serveur Laravel
php artisan serve

# Serveur Vite (assets)
npm run dev
```

> 🌐 Accédez à l’application : [http://127.0.0.1:8000](http://127.0.0.1:8000)

---

## 🎨 Conventions & Qualité du Code

* Respect des standards **PSR-12** pour le code PHP.
* Utilisation exclusive de **classes utilitaires Tailwind CSS** pour le style.
* Code commenté et structuré pour faciliter l’évolution du projet.
* Préparation à la **CI/CD (GitHub Actions)** pour déploiement futur.

---

## 💬 À Propos du Développeur

> *Ce projet a été conçu et développé avec passion, souci du détail et amour du design.*
> Pour toute question, collaboration ou maintenance, contactez :
> 📧 **adelawale927@gmail.com**
> ou consultez notre profil GitHub / LinkedIn(www.linkedin.com/in/luc-arthur-lawale-00a489334).
