<?php
include 'connexion.php';
include_once 'function.php';
requireAdmin();

if (!empty($_POST['id_article']) && !empty($_POST['quantite']) && $_POST['quantite'] > 0) {
    $req = $connexion->prepare("UPDATE article SET quantite=quantite+? WHERE id=?");
    $req->execute([(int)$_POST['quantite'], $_POST['id_article']]);

    $mvt = $connexion->prepare("INSERT INTO mouvement_stock(id_article, id_utilisateur, type_mouvement, quantite, motif) VALUES(?,?,'entree',?,?)");
    $mvt->execute([$_POST['id_article'], $_SESSION['user']['id'], (int)$_POST['quantite'], htmlspecialchars($_POST['motif'] ?? 'Entrée stock')]);

    $_SESSION['message']['text'] = "Entrée stock enregistrée";
    $_SESSION['message']['type'] = "success";
} else {
    $_SESSION['message']['text'] = "Paramètres invalides";
    $_SESSION['message']['type'] = "danger";
}
header('Location: ../vue/articles_admin.php');
