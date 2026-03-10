<?php
// ajoutArticle.php
include 'connexion.php';
include_once 'function.php';
requireAdmin();

if (
    !empty($_POST['code_barre']) &&
    !empty($_POST['nom_article']) &&
    !empty($_POST['id_categorie']) &&
    isset($_POST['quantite']) &&
    $_POST['quantite'] !== ''
) {
    // Vérifier unicité code barre
    $check = $connexion->prepare("SELECT id FROM article WHERE code_barre=?");
    $check->execute([$_POST['code_barre']]);
    if ($check->fetch()) {
        $_SESSION['message']['text'] = "Ce code-barres existe déjà";
        $_SESSION['message']['type'] = "danger";
        header('Location: ../vue/articles_admin.php');
        exit;
    }

    $images = null;
    if (!empty($_FILES['images']['name'])) {
        $folder = "../public/images/";
        if (!is_dir($folder)) mkdir($folder, 0777, true);
        $ext = pathinfo($_FILES['images']['name'], PATHINFO_EXTENSION);
        $name = uniqid() . '.' . $ext;
        $destination = $folder . $name;
        if (move_uploaded_file($_FILES['images']['tmp_name'], $destination)) {
            $images = $destination;
        }
    }

    $sql = "INSERT INTO article(code_barre, nom_article, id_categorie, quantite, description, images) VALUES(?,?,?,?,?,?)";
    $req = $connexion->prepare($sql);
    $req->execute([
        trim($_POST['code_barre']),
        htmlspecialchars(trim($_POST['nom_article'])),
        $_POST['id_categorie'],
        (int)$_POST['quantite'],
        htmlspecialchars($_POST['description'] ?? ''),
        $images
    ]);

    if ($req->rowCount() != 0) {
        // Mouvement entrée
        $mvt = $connexion->prepare("INSERT INTO mouvement_stock(id_article, id_utilisateur, type_mouvement, quantite, motif) VALUES(?,?,'entree',?,'Ajout initial')");
        $mvt->execute([$connexion->lastInsertId(), $_SESSION['user']['id'], $_POST['quantite']]);
        
        $_SESSION['message']['text'] = "Article ajouté avec succès";
        $_SESSION['message']['type'] = "success";
    } else {
        $_SESSION['message']['text'] = "Erreur lors de l'ajout";
        $_SESSION['message']['type'] = "danger";
    }
} else {
    $_SESSION['message']['text'] = "Informations obligatoires manquantes";
    $_SESSION['message']['type'] = "danger";
}

header('Location: ../vue/articles_admin.php');
