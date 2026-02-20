<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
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

    $check = $pdo->prepare("SELECT quantite FROM panier WHERE code_client = :client AND code_exemplaire = :exemplaire");
    $check->execute([
        ':client' => $code_client,
        ':exemplaire' => $code_exemplaire
    ]);

    if ($check->rowCount() > 0) {
        $update = $pdo->prepare("UPDATE panier SET quantite = quantite + 1 WHERE code_client = :client AND code_exemplaire = :exemplaire");
        $update->execute([
            ':client' => $code_client,
            ':exemplaire' => $code_exemplaire
        ]);
    } else {
        $insert = $pdo->prepare("INSERT INTO panier (code_client, code_exemplaire, quantite) VALUES (:client, :exemplaire, 1)");
        $insert->execute([
            ':client' => $code_client,
            ':exemplaire' => $code_exemplaire
        ]);
    }

    echo "OK";

} catch (PDOException $e) {
    http_response_code(500);
    echo "Erreur serveur : " . $e->getMessage();
}
