<?php
require_once "connexion.php";

header("Content-Type: application/json; charset=UTF-8");

if (!isset($_GET['code_client'])) {
    echo json_encode(["error" => "Paramètre manquant"]);
    exit;
}

try {
    $pdo = new PDO("pgsql:host=$host;dbname=$db", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->prepare("SELECT nom, prenom FROM clients WHERE code = :code");
    $stmt->execute([':code' => $_GET['code_client']]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($result) {
        echo json_encode($result);
    } else {
        echo json_encode(["error" => "Client introuvable"]);
    }

} catch (PDOException $e) {
    echo json_encode(["error" => $e->getMessage()]);
}
?>
