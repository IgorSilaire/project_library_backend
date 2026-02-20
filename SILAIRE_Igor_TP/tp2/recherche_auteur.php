<?php
require_once "connexion.php"; 

header("Content-Type: application/json; charset=UTF-8");

try {
    $pdo = new PDO("pgsql:host=localhost;dbname=livres", "postgres", "passwordpostgres");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if (!isset($_GET['recherche']) || empty(trim($_GET['recherche']))) {
        echo json_encode([]); 
        exit;
    }
    $recherche = '%' . $_GET['recherche'] . '%';
    $stmt = $pdo->prepare("SELECT code, nom, prenom FROM auteurs WHERE nom ILIKE :recherche");
    $stmt->bindParam(':recherche', $recherche, PDO::PARAM_STR);
    $stmt->execute();

    $resultats = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($resultats, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
} catch (PDOException $e) {
    echo json_encode(["error" => $e->getMessage()]);
    exit;
}
?>
