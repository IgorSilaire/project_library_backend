<?php
$host = 'localhost';
$db = 'livres'; 
$user = 'postgres';
$password = 'passwordpostgres';

header("Content-Type: application/json; charset=UTF-8");

try {
    $pdo = new PDO("pgsql:host=$host;dbname=$db", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if (!isset($_GET['code_auteur']) || empty($_GET['code_auteur'])) {
        echo json_encode([]); 
        exit;
    }

    $codeAuteur = $_GET['code_auteur'];

    $stmt = $pdo->prepare("
        SELECT o.nom AS titre, o.parution 
        FROM public.ouvrage o
        JOIN public.ecrit_par e ON o.code = e.code_ouvrage
        WHERE e.code_auteur = :codeAuteur
    ");
    $stmt->bindParam(':codeAuteur', $codeAuteur, PDO::PARAM_INT);
    $stmt->execute();

    $resultats = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($resultats, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;

} catch (PDOException $e) {
    echo json_encode(["error" => $e->getMessage()]);
    exit;
}
?>
