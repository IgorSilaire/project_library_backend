<?php
require_once "connexion.php";

if (!isset($_POST['code_client'])) {
    http_response_code(400);
    echo "Paramètre code_client manquant.";
    exit;
}

$code_client = intval($_POST['code_client']);

try {
    $pdo = new PDO("pgsql:host=$host;dbname=$db", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->prepare("DELETE FROM panier WHERE code_client = :client");
    $stmt->execute([':client' => $code_client]);

    echo "OK";

} catch (PDOException $e) {
    http_response_code(500);
    echo "Erreur serveur : " . $e->getMessage();
}
