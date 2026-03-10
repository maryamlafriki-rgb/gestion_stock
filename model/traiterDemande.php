<?php
include 'connexion.php';
include_once 'function.php';
requireAdmin();

if (!empty($_POST['id_demande']) && !empty($_POST['action'])) {
    $demande = getDemande($_POST['id_demande']);

    if (!$demande) {
        $_SESSION['message']['text'] = "Demande introuvable";
        $_SESSION['message']['type'] = "danger";
        header('Location: ../vue/demandes_admin.php');
        exit;
    }

    if ($demande['statut'] !== 'en_attente') {
        $_SESSION['message']['text'] = "Cette demande a déjà été traitée";
        $_SESSION['message']['type'] = "warning";
        header('Location: ../vue/demandes_admin.php');
        exit;
    }

    if ($_POST['action'] === 'accepter') {
        // Vérifier stock
        if ($demande['quantite_demandee'] > $demande['stock_dispo']) {
            $_SESSION['message']['text'] = "Stock insuffisant pour accepter cette demande";
            $_SESSION['message']['type'] = "danger";
            header('Location: ../vue/demandes_admin.php');
            exit;
        }

        // Mettre à jour la demande
        $req = $connexion->prepare("UPDATE demande SET statut='acceptee', date_traitement=NOW(), commentaire_admin=? WHERE id=?");
        $req->execute([htmlspecialchars($_POST['commentaire'] ?? ''), $_POST['id_demande']]);

        // Réduire le stock
        $req2 = $connexion->prepare("UPDATE article SET quantite=quantite-? WHERE id=?");
        $req2->execute([$demande['quantite_demandee'], $demande['id_article']]);

        // Créer la prise en charge
        $req3 = $connexion->prepare("INSERT INTO prise_en_charge(id_demande, id_formateur, id_admin, id_article, quantite) VALUES(?,?,?,?,?)");
        $req3->execute([
            $_POST['id_demande'],
            $demande['id_formateur'],
            $_SESSION['user']['id'],
            $demande['id_article'],
            $demande['quantite_demandee']
        ]);

        // Enregistrer mouvement
        $req4 = $connexion->prepare("INSERT INTO mouvement_stock(id_article, id_utilisateur, type_mouvement, quantite, motif) VALUES(?,?,'sortie',?,?)");
        $req4->execute([
            $demande['id_article'],
            $_SESSION['user']['id'],
            $demande['quantite_demandee'],
            'Demande #' . $_POST['id_demande'] . ' - ' . $demande['nom'] . ' ' . $demande['prenom']
        ]);

        $pec_id = $connexion->lastInsertId();

        // Récupérer l'ID de la prise en charge créée
        $pec = $connexion->prepare("SELECT id FROM prise_en_charge WHERE id_demande=?");
        $pec->execute([$_POST['id_demande']]);
        $pec_row = $pec->fetch();

        $_SESSION['message']['text'] = "Demande acceptée avec succès. Prise en charge générée.";
        $_SESSION['message']['type'] = "success";
        $_SESSION['redirect_pec'] = $pec_row['id'];

    } elseif ($_POST['action'] === 'refuser') {
        $req = $connexion->prepare("UPDATE demande SET statut='refusee', date_traitement=NOW(), commentaire_admin=? WHERE id=?");
        $req->execute([htmlspecialchars($_POST['commentaire'] ?? ''), $_POST['id_demande']]);

        $_SESSION['message']['text'] = "Demande refusée.";
        $_SESSION['message']['type'] = "warning";
    }
} else {
    $_SESSION['message']['text'] = "Paramètres manquants";
    $_SESSION['message']['type'] = "danger";
}

header('Location: ../vue/demandes_admin.php');
