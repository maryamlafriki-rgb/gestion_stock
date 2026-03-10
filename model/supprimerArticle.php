<?php
include 'connexion.php';
include_once 'function.php';
requireAdmin();

if (!empty($_POST['id'])) {
    $id = (int)$_POST['id'];

    // Vérifier si l'article a des demandes ou prises en charge liées
    $check = $connexion->prepare("SELECT COUNT(*) AS total FROM demande WHERE id_article=?");
    $check->execute([$id]);
    $nb_demandes = $check->fetch()['total'];

    $check2 = $connexion->prepare("SELECT COUNT(*) AS total FROM prise_en_charge WHERE id_article=?");
    $check2->execute([$id]);
    $nb_pec = $check2->fetch()['total'];

    if ($nb_demandes > 0 || $nb_pec > 0) {
        $_SESSION['message']['text'] = "Impossible de supprimer cet article : il est lié à des demandes ou prises en charge existantes.";
        $_SESSION['message']['type'] = "danger";
    } else {
        // Supprimer les mouvements liés
        $connexion->prepare("DELETE FROM mouvement_stock WHERE id_article=?")->execute([$id]);
        // Supprimer l'article
        $req = $connexion->prepare("DELETE FROM article WHERE id=?");
        $req->execute([$id]);

        if ($req->rowCount() != 0) {
            $_SESSION['message']['text'] = "Article supprimé avec succès";
            $_SESSION['message']['type'] = "success";
        } else {
            $_SESSION['message']['text'] = "Erreur lors de la suppression";
            $_SESSION['message']['type'] = "danger";
        }
    }
} else {
    $_SESSION['message']['text'] = "Paramètre manquant";
    $_SESSION['message']['type'] = "danger";
}

header('Location: ../vue/articles_admin.php');