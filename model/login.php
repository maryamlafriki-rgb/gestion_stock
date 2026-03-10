<?php
include 'connexion.php';

if (!empty($_POST['email']) && !empty($_POST['mot_de_passe'])) {
    $req = $connexion->prepare("SELECT * FROM utilisateur WHERE email=?");
    $req->execute([strtolower(trim($_POST['email']))]);
    $user = $req->fetch();

    if ($user && password_verify($_POST['mot_de_passe'], $user['mot_de_passe'])) {
        if ($user['statut'] === 'en_attente') {
            $_SESSION['message']['text'] = "Votre compte est en attente de validation par l'administrateur.";
            $_SESSION['message']['type'] = "warning";
            header('Location: ../vue/login.php');
            exit;
        }
        if ($user['statut'] === 'inactif') {
            $_SESSION['message']['text'] = "Votre compte a été désactivé. Contactez l'administrateur.";
            $_SESSION['message']['type'] = "danger";
            header('Location: ../vue/login.php');
            exit;
        }

        $_SESSION['user'] = $user;

        if ($user['role'] === 'admin') {
            header('Location: ../vue/dashboard_admin.php');
        } else {
            header('Location: ../vue/dashboard_formateur.php');
        }
        exit;
    } else {
        $_SESSION['message']['text'] = "Email ou mot de passe incorrect";
        $_SESSION['message']['type'] = "danger";
    }
} else {
    $_SESSION['message']['text'] = "Veuillez remplir tous les champs";
    $_SESSION['message']['type'] = "danger";
}

header('Location: ../vue/login.php');
