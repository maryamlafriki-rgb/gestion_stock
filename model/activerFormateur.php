<?php
include 'connexion.php';
include_once 'function.php';
requireAdmin();

if (!empty($_POST['id_user']) && !empty($_POST['action'])) {
    $statut = $_POST['action'] === 'activer' ? 'actif' : 'inactif';
    $req = $connexion->prepare("UPDATE utilisateur SET statut=? WHERE id=? AND role='formateur'");
    $req->execute([$statut, $_POST['id_user']]);
    $_SESSION['message']['text'] = "Compte formateur " . ($statut === 'actif' ? 'activé' : 'désactivé') . " avec succès";
    $_SESSION['message']['type'] = "success";
} else {
    $_SESSION['message']['text'] = "Paramètres invalides";
    $_SESSION['message']['type'] = "danger";
}
header('Location: ../vue/formateurs_admin.php');
