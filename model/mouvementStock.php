<?php
include 'connexion.php';
include_once 'function.php';
requireAdmin();

if (
    !empty($_POST['id_article']) &&
    !empty($_POST['quantite']) &&
    $_POST['quantite'] > 0 &&
    !empty($_POST['type_mouvement']) &&
    in_array($_POST['type_mouvement'], ['entree', 'sortie'])
) {
    $id_article = (int)$_POST['id_article'];
    $quantite   = (int)$_POST['quantite'];
    $type       = $_POST['type_mouvement'];
    $motif      = htmlspecialchars($_POST['motif'] ?? '');

    // Si sortie → vérifier stock suffisant
    if ($type === 'sortie') {
        $article = getArticle($id_article);
        if (!$article) {
            $_SESSION['message']['text'] = "Article introuvable";
            $_SESSION['message']['type'] = "danger";
            header('Location: ../vue/articles_admin.php');
            exit;
        }
        if ($quantite > $article['quantite']) {
            $_SESSION['message']['text'] = "Stock insuffisant ! Stock actuel : " . $article['quantite'];
            $_SESSION['message']['type'] = "danger";
            header('Location: ../vue/articles_admin.php');
            exit;
        }
        $sql_update = "UPDATE article SET quantite=quantite-? WHERE id=?";
    } else {
        $sql_update = "UPDATE article SET quantite=quantite+? WHERE id=?";
    }

    $req = $connexion->prepare($sql_update);
    $req->execute([$quantite, $id_article]);

    // Enregistrer mouvement
    $mvt = $connexion->prepare("INSERT INTO mouvement_stock(id_article, id_utilisateur, type_mouvement, quantite, motif) VALUES(?,?,?,?,?)");
    $mvt->execute([$id_article, $_SESSION['user']['id'], $type, $quantite, $motif ?: ($type === 'entree' ? 'Entrée manuelle' : 'Sortie manuelle')]);

    $label = $type === 'entree' ? 'Entrée' : 'Sortie';
    $_SESSION['message']['text'] = "$label de stock enregistrée avec succès ($quantite unité(s))";
    $_SESSION['message']['type'] = "success";
} else {
    $_SESSION['message']['text'] = "Paramètres invalides";
    $_SESSION['message']['type'] = "danger";
}

header('Location: ../vue/articles_admin.php');