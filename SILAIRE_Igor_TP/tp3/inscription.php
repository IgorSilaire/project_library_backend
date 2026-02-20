<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once "connexion.php";

header("Content-Type: application/json; charset=UTF-8");

try {

    $pdo = new PDO("pgsql:host=$host;dbname=$db", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $champs = ['nom', 'prenom', 'adresse', 'cp', 'ville', 'pays'];
    foreach ($champs as $champ) {
        if (empty($_POST[$champ])) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Champ manquant : $champ"]);
            exit;
        }
    }

    $stmt = $pdo->prepare("SELECT inscription(:nom, :prenom, :adresse, :cp, :ville, :pays)");
    $stmt->execute([
        ':nom' => $_POST['nom'],
        ':prenom' => $_POST['prenom'],
        ':adresse' => $_POST['adresse'],
        ':cp' => $_POST['cp'],
        ':ville' => $_POST['ville'],
        ':pays' => $_POST['pays']
    ]);

    $code_client = $stmt->fetchColumn();

    if ($code_client == 0) {
        echo json_encode(["status" => "no", "message" => "Ce client existe déjà."]);
    } else {
        setcookie("code_client", $code_client, 0, "/"); 
        echo json_encode(["status" => "ok", "code_client" => $code_client]);
    }

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>
