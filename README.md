# StockScan – Système de Gestion de Stock par Code-Barres

## 🚀 Installation

### Prérequis
- XAMPP / WAMP / Laragon (PHP 7.4+ & MySQL)
- Navigateur web
- Scanner code-barres USB (optionnel, saisie manuelle possible)

### Étapes

1. **Copier le projet** dans le dossier `htdocs` (XAMPP) ou `www` (WAMP)
   ```
   htdocs/stockscan/
   ```

2. **Importer la base de données**
   - Ouvrir phpMyAdmin → http://localhost/phpmyadmin
   - Importer le fichier `stockscan.sql`

3. **Configurer la connexion** dans `model/connexion.php`
   ```php
   $nom_serveur = "localhost";
   $nom_base_de_donne = "stockscan";
   $utilisateur = "root";
   $motpass = "";  // Votre mot de passe MySQL
   ```

4. **Accéder à l'application**
   ```
   http://localhost/stockscan/
   ```

---

## 👤 Compte admin par défaut

| Champ | Valeur |
|-------|--------|
| Email | `admin@stockscan.ma` |
| Mot de passe | `password` |

> ⚠️ Changez le mot de passe après la première connexion !

---

## 📁 Structure du projet

```
stockscan/
├── index.php                    ← Redirection automatique
├── stockscan.sql                ← Base de données
│
├── model/
│   ├── connexion.php            ← Config BDD
│   ├── function.php             ← Toutes les fonctions
│   ├── login.php                ← Traitement connexion
│   ├── inscription.php          ← Traitement inscription
│   ├── logout.php               ← Déconnexion
│   ├── ajoutArticle.php         ← Ajouter article
│   ├── modifArticle.php         ← Modifier article
│   ├── entreeStock.php          ← Entrée stock
│   ├── ajoutDemande.php         ← Formateur soumet demande
│   ├── traiterDemande.php       ← Admin accepte/refuse
│   ├── activerFormateur.php     ← Admin active compte
│   └── scanArticle.php          ← API AJAX scan
│
├── vue/
│   ├── login.php                ← Page connexion
│   ├── inscription.php          ← Page inscription formateur
│   ├── entete.php               ← En-tête + sidebar (inclus)
│   ├── pied.php                 ← Pied de page + JS (inclus)
│   │
│   ├── dashboard_admin.php      ← Tableau de bord admin
│   ├── articles_admin.php       ← Gestion articles + stock
│   ├── demandes_admin.php       ← Valider/refuser demandes
│   ├── prises_en_charge_admin.php
│   ├── formateurs_admin.php     ← Activer/désactiver formateurs
│   ├── mouvements_admin.php     ← Historique mouvements
│   │
│   ├── dashboard_formateur.php  ← Tableau de bord formateur
│   ├── scanner_formateur.php    ← Scanner code-barres
│   ├── demande_formateur.php    ← Nouvelle demande
│   ├── mes_demandes.php         ← Suivi mes demandes
│   ├── mes_prises.php           ← Mes prises en charge
│   └── prise_en_charge.php      ← Document imprimable PEC
│
└── public/
    └── css/style.css            ← Styles
```

---

## 🔄 Flux de travail

```
Formateur s'inscrit
       ↓
Admin active le compte
       ↓
Formateur se connecte
       ↓
Formateur scanne un article (ou cherche manuellement)
       ↓
Formateur envoie une demande avec quantité + motif
       ↓
Admin reçoit notification → examine le stock → accepte ou refuse
       ↓
Si accepté → Prise en Charge générée automatiquement
       ↓
Formateur imprime la PEC → la signe → l'envoie au chef de pôle
       ↓
Stock mis à jour automatiquement
```

---

## 🔒 Sécurité
- Mots de passe hashés avec `password_hash()` (bcrypt)
- Sessions PHP sécurisées
- Contrôle d'accès par rôle (admin / formateur)
- Protection contre les injections SQL (PDO préparé)
- Validation côté serveur sur toutes les entrées

---

## 🖨️ Impression de la Prise en Charge
La page `prise_en_charge.php` est optimisée pour l'impression :
- Mise en page A4
- Zones de signature formateur + chef de pôle
- Bouton "Imprimer" dans l'interface
- Les éléments de navigation sont masqués à l'impression
