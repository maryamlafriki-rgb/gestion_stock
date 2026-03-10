<?php
include 'connexion.php';
include_once 'function.php';
requireFormateur();

if (!empty($_POST['id_article']) && !empty($_POST['quantite_demandee'])) {
    $article = getArticle($_POST['id_article']);

    if (!$article) {
        $_SESSION['message']['text'] = "Article introuvable";
        $_SESSION['message']['type'] = "danger";
        header('Location: ../vue/demande_formateur.php');
        exit;
    }

    if ($_POST['quantite_demandee'] > $article['quantite']) {
        $_SESSION['message']['text'] = "Quantité demandée supérieure au stock disponible (" . $article['quantite'] . " disponible)";
        $_SESSION['message']['type'] = "danger";
        header('Location: ../vue/demande_formateur.php');
        exit;
    }

    $sql = "INSERT INTO demande(id_formateur, id_article, quantite_demandee, motif) VALUES(?,?,?,?)";
    $req = $connexion->prepare($sql);
    $req->execute([
        $_SESSION['user']['id'],
        $_POST['id_article'],
        $_POST['quantite_demandee'],
        htmlspecialchars($_POST['motif'] ?? '')
    ]);

    if ($req->rowCount() != 0) {
        $_SESSION['message']['text'] = "Votre demande a été envoyée au chef de pôle. Vous serez notifié après validation.";
        $_SESSION['message']['type'] = "success";
    } else {
        $_SESSION['message']['text'] = "Erreur lors de l'envoi de la demande";
        $_SESSION['message']['type'] = "danger";
    }
} else {
    $_SESSION['message']['text'] = "Informations manquantes";
    $_SESSION['message']['type'] = "danger";
}

header('Location: ../vue/demande_formateur.php');
