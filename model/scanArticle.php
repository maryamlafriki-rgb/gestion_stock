<?php
include 'connexion.php';
include_once 'function.php';
header('Content-Type: application/json');

if (!isConnected()) {
    echo json_encode(['success' => false, 'message' => 'Non authentifié']);
    exit;
}

if (!empty($_GET['code'])) {
    $article = getArticleByCodeBarre(trim($_GET['code']));
    if ($article) {
        echo json_encode([
            'success' => true,
            'article' => $article
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Article non trouvé dans le stock'
        ]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Code-barres manquant']);
}
