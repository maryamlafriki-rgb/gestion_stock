<?php
include_once 'connexion.php';

// ============================================================
// AUTH
// ============================================================

function isConnected() {
    return isset($_SESSION['user']);
}

function isAdmin() {
    return isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin';
}

function isFormateur() {
    return isset($_SESSION['user']) && $_SESSION['user']['role'] === 'formateur';
}

function requireAuth() {
    if (!isConnected()) {
        header('Location: ../vue/login.php');
        exit;
    }
}

function requireAdmin() {
    requireAuth();
    if (!isAdmin()) {
        header('Location: ../vue/dashboard_formateur.php');
        exit;
    }
}

function requireFormateur() {
    requireAuth();
    if (!isFormateur()) {
        header('Location: ../vue/dashboard_admin.php');
        exit;
    }
}

// ============================================================
// UTILISATEURS
// ============================================================

function getUtilisateur($id = null) {
    global $connexion;
    if ($id) {
        $req = $connexion->prepare("SELECT * FROM utilisateur WHERE id=?");
        $req->execute([$id]);
        return $req->fetch();
    }
    $req = $connexion->prepare("SELECT * FROM utilisateur ORDER BY date_inscription DESC");
    $req->execute();
    return $req->fetchAll();
}

function getFormateurs() {
    global $connexion;
    $req = $connexion->prepare("SELECT * FROM utilisateur WHERE role='formateur' ORDER BY nom");
    $req->execute();
    return $req->fetchAll();
}

function getFormateursEnAttente() {
    global $connexion;
    $req = $connexion->prepare("SELECT * FROM utilisateur WHERE role='formateur' AND statut='en_attente' ORDER BY date_inscription DESC");
    $req->execute();
    return $req->fetchAll();
}

function countFormateursEnAttente() {
    global $connexion;
    $req = $connexion->prepare("SELECT COUNT(*) AS total FROM utilisateur WHERE role='formateur' AND statut='en_attente'");
    $req->execute();
    return $req->fetch()['total'];
}

// ============================================================
// ARTICLES
// ============================================================

function getArticle($id = null) {
    global $connexion;
    if ($id) {
        $req = $connexion->prepare("SELECT a.*, c.libelle_categorie FROM article a 
            JOIN categorie_article c ON a.id_categorie = c.id WHERE a.id=?");
        $req->execute([$id]);
        return $req->fetch();
    }
    $req = $connexion->prepare("SELECT a.*, c.libelle_categorie FROM article a 
        JOIN categorie_article c ON a.id_categorie = c.id ORDER BY a.nom_article");
    $req->execute();
    return $req->fetchAll();
}

function getArticleByCodeBarre($code) {
    global $connexion;
    $req = $connexion->prepare("SELECT a.*, c.libelle_categorie FROM article a 
        JOIN categorie_article c ON a.id_categorie = c.id WHERE a.code_barre=?");
    $req->execute([$code]);
    return $req->fetch();
}

function searchArticles($q) {
    global $connexion;
    $q = "%$q%";
    $req = $connexion->prepare("SELECT a.*, c.libelle_categorie FROM article a 
        JOIN categorie_article c ON a.id_categorie = c.id 
        WHERE a.nom_article LIKE ? OR a.code_barre LIKE ? ORDER BY a.nom_article");
    $req->execute([$q, $q]);
    return $req->fetchAll();
}

function countArticles() {
    global $connexion;
    $req = $connexion->prepare("SELECT COUNT(*) AS total FROM article");
    $req->execute();
    return $req->fetch()['total'];
}

function getArticlesStockFaible($seuil = 3) {
    global $connexion;
    $req = $connexion->prepare("SELECT a.*, c.libelle_categorie FROM article a 
        JOIN categorie_article c ON a.id_categorie = c.id WHERE a.quantite <= ? ORDER BY a.quantite");
    $req->execute([$seuil]);
    return $req->fetchAll();
}

// ============================================================
// CATEGORIES
// ============================================================

function getCategorie($id = null) {
    global $connexion;
    if ($id) {
        $req = $connexion->prepare("SELECT * FROM categorie_article WHERE id=?");
        $req->execute([$id]);
        return $req->fetch();
    }
    $req = $connexion->prepare("SELECT * FROM categorie_article ORDER BY libelle_categorie");
    $req->execute();
    return $req->fetchAll();
}

// ============================================================
// DEMANDES
// ============================================================

function getDemande($id = null) {
    global $connexion;
    if ($id) {
        $req = $connexion->prepare("SELECT d.*, a.nom_article, a.code_barre, a.quantite AS stock_dispo,
            u.nom, u.prenom, u.email, u.telephone, c.libelle_categorie
            FROM demande d
            JOIN article a ON d.id_article = a.id
            JOIN utilisateur u ON d.id_formateur = u.id
            JOIN categorie_article c ON a.id_categorie = c.id
            WHERE d.id=?");
        $req->execute([$id]);
        return $req->fetch();
    }
    $req = $connexion->prepare("SELECT d.*, a.nom_article, a.code_barre, 
            u.nom, u.prenom, a.quantite AS stock_dispo
            FROM demande d
            JOIN article a ON d.id_article = a.id
            JOIN utilisateur u ON d.id_formateur = u.id
            ORDER BY d.date_demande DESC");
    $req->execute();
    return $req->fetchAll();
}

function getDemandesFormateur($id_formateur) {
    global $connexion;
    $req = $connexion->prepare("SELECT d.*, a.nom_article, a.code_barre
            FROM demande d
            JOIN article a ON d.id_article = a.id
            WHERE d.id_formateur = ?
            ORDER BY d.date_demande DESC");
    $req->execute([$id_formateur]);
    return $req->fetchAll();
}

function getDemandesEnAttente() {
    global $connexion;
    $req = $connexion->prepare("SELECT d.*, a.nom_article, a.quantite AS stock_dispo,
            u.nom, u.prenom
            FROM demande d
            JOIN article a ON d.id_article = a.id
            JOIN utilisateur u ON d.id_formateur = u.id
            WHERE d.statut = 'en_attente'
            ORDER BY d.date_demande ASC");
    $req->execute();
    return $req->fetchAll();
}

function countDemandesEnAttente() {
    global $connexion;
    $req = $connexion->prepare("SELECT COUNT(*) AS total FROM demande WHERE statut='en_attente'");
    $req->execute();
    return $req->fetch()['total'];
}

// ============================================================
// PRISE EN CHARGE
// ============================================================

function getPriseEnCharge($id = null) {
    global $connexion;
    if ($id) {
        $req = $connexion->prepare("SELECT p.*, 
            uf.nom AS formateur_nom, uf.prenom AS formateur_prenom, uf.telephone AS formateur_tel,
            ua.nom AS admin_nom, ua.prenom AS admin_prenom,
            a.nom_article, a.code_barre, c.libelle_categorie,
            d.motif, d.date_demande
            FROM prise_en_charge p
            JOIN utilisateur uf ON p.id_formateur = uf.id
            JOIN utilisateur ua ON p.id_admin = ua.id
            JOIN article a ON p.id_article = a.id
            JOIN categorie_article c ON a.id_categorie = c.id
            JOIN demande d ON p.id_demande = d.id
            WHERE p.id=?");
        $req->execute([$id]);
        return $req->fetch();
    }
    $req = $connexion->prepare("SELECT p.*, 
            uf.nom AS formateur_nom, uf.prenom AS formateur_prenom,
            a.nom_article
            FROM prise_en_charge p
            JOIN utilisateur uf ON p.id_formateur = uf.id
            JOIN article a ON p.id_article = a.id
            ORDER BY p.date_prise DESC");
    $req->execute();
    return $req->fetchAll();
}

function getPrisesEnChargeFormateur($id_formateur) {
    global $connexion;
    $req = $connexion->prepare("SELECT p.*, a.nom_article, a.code_barre
            FROM prise_en_charge p
            JOIN article a ON p.id_article = a.id
            WHERE p.id_formateur = ?
            ORDER BY p.date_prise DESC");
    $req->execute([$id_formateur]);
    return $req->fetchAll();
}

// ============================================================
// STATISTIQUES DASHBOARD
// ============================================================

function statTotalArticles() {
    global $connexion;
    $req = $connexion->prepare("SELECT COUNT(*) AS total FROM article");
    $req->execute();
    return $req->fetch()['total'];
}

function statTotalFormateurs() {
    global $connexion;
    $req = $connexion->prepare("SELECT COUNT(*) AS total FROM utilisateur WHERE role='formateur' AND statut='actif'");
    $req->execute();
    return $req->fetch()['total'];
}

function statDemandesAujourdhui() {
    global $connexion;
    $req = $connexion->prepare("SELECT COUNT(*) AS total FROM demande WHERE DATE(date_demande)=CURDATE()");
    $req->execute();
    return $req->fetch()['total'];
}

function statPrisesEnChargeMois() {
    global $connexion;
    $req = $connexion->prepare("SELECT COUNT(*) AS total FROM prise_en_charge WHERE MONTH(date_prise)=MONTH(NOW()) AND YEAR(date_prise)=YEAR(NOW())");
    $req->execute();
    return $req->fetch()['total'];
}

function getMouvements($limit = 20) {
    global $connexion;
    $limit = (int)$limit;
    $req = $connexion->prepare("SELECT m.*, a.nom_article, u.nom, u.prenom 
        FROM mouvement_stock m
        JOIN article a ON m.id_article = a.id
        JOIN utilisateur u ON m.id_utilisateur = u.id
        ORDER BY m.date_mouvement DESC LIMIT $limit");
    $req->execute();
    return $req->fetchAll();
}