<?php
require_once "connexion.php";

if (empty($_POST['code_client']) || empty($_POST['code_exemplaire'])) {
    http_response_code(400);
    echo "Paramètres manquants";
    exit;
}

$code_client = intval($_POST['code_client']);
$code_exemplaire = intval($_POST['code_exemplaire']);

try {
    $pdo = new PDO("pgsql:host=$host;dbname=$db", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->prepare("DELETE FROM panier WHERE code_client = :client AND code_exemplaire = :exemplaire");
    $stmt->execute([
        ':client' => $code_client,
        ':exemplaire' => $code_exemplaire
    ]);

    echo "OK";

} catch (PDOException $e) {
    http_response_code(500);
    echo "Erreur serveur : " . $e->getMessage();
}
