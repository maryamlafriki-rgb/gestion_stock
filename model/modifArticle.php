<?php
// modifArticle.php
include 'connexion.php';
include_once 'function.php';
requireAdmin();

if (!empty($_POST['id']) && !empty($_POST['nom_article']) && !empty($_POST['id_categorie'])) {
    $sql = "UPDATE article SET nom_article=?, id_categorie=?, description=? WHERE id=?";
    $req = $connexion->prepare($sql);
    $req->execute([
        htmlspecialchars(trim($_POST['nom_article'])),
        $_POST['id_categorie'],
        htmlspecialchars($_POST['description'] ?? ''),
        $_POST['id']
    ]);
    $_SESSION['message']['text'] = "Article modifié avec succès";
    $_SESSION['message']['type'] = "success";
} else {
    $_SESSION['message']['text'] = "Informations manquantes";
    $_SESSION['message']['type'] = "danger";
}
header('Location: ../vue/articles_admin.php');
