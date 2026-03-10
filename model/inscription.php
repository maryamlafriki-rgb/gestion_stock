<?php
include 'connexion.php';

if (
    !empty($_POST['nom']) &&
    !empty($_POST['prenom']) &&
    !empty($_POST['email']) &&
    !empty($_POST['telephone']) &&
    !empty($_POST['mot_de_passe']) &&
    !empty($_POST['confirm_mdp'])
) {
    // Vérifier que les mots de passe correspondent
    if ($_POST['mot_de_passe'] !== $_POST['confirm_mdp']) {
        $_SESSION['message']['text'] = "Les mots de passe ne correspondent pas";
        $_SESSION['message']['type'] = "danger";
        header('Location: ../vue/inscription.php');
        exit;
    }

    // Vérifier que l'email n'existe pas déjà
    $check = $connexion->prepare("SELECT id FROM utilisateur WHERE email=?");
    $check->execute([$_POST['email']]);
    if ($check->fetch()) {
        $_SESSION['message']['text'] = "Cet email est déjà utilisé";
        $_SESSION['message']['type'] = "danger";
        header('Location: ../vue/inscription.php');
        exit;
    }

    $mdp_hash = password_hash($_POST['mot_de_passe'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO utilisateur(nom, prenom, email, telephone, mot_de_passe, role, statut) VALUES(?,?,?,?,?,'formateur','en_attente')";
    $req = $connexion->prepare($sql);
    $req->execute([
        htmlspecialchars(trim($_POST['nom'])),
        htmlspecialchars(trim($_POST['prenom'])),
        strtolower(trim($_POST['email'])),
        $_POST['telephone'],
        $mdp_hash
    ]);

    if ($req->rowCount() != 0) {
        $_SESSION['message']['text'] = "Inscription réussie ! Votre compte est en attente de validation par l'administrateur.";
        $_SESSION['message']['type'] = "success";
    } else {
        $_SESSION['message']['text'] = "Erreur lors de l'inscription";
        $_SESSION['message']['type'] = "danger";
    }
} else {
    $_SESSION['message']['text'] = "Tous les champs sont obligatoires";
    $_SESSION['message']['type'] = "danger";
}

header('Location: ../vue/inscription.php');
