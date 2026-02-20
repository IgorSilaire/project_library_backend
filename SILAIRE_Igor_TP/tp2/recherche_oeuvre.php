<?php
require_once "connexion.php";

header("Content-Type: application/json; charset=UTF-8");

try {
    $pdo = new PDO("pgsql:host=$host;dbname=$db", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec("SET NAMES 'utf8'");

    if (!isset($_GET['recherche']) || empty(trim($_GET['recherche']))) {
        echo json_encode([]);
        exit;
    }

    $recherche = '%' . $_GET['recherche'] . '%';

    $stmt = $pdo->prepare("
        SELECT o.code, o.nom, o.parution, 
               e.code AS exemplaire_code, e.prix, ed.nom AS editeur
        FROM public.ouvrage o 
        LEFT JOIN public.exemplaire e ON o.code = e.code_ouvrage 
        LEFT JOIN public.editeurs ed ON e.code_editeur = ed.code
        WHERE o.nom ILIKE :recherche
    ");
    $stmt->bindParam(':recherche', $recherche, PDO::PARAM_STR);
    $stmt->execute();

    $resultats = [];
    
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $code = $row["code"];

        if (!isset($resultats[$code])) {
            $resultats[$code] = [
                "code" => $row["code"],
                "nom" => $row["nom"],
                "parution" => $row["parution"],
                "exemplaires" => []
            ];
        }

        if ($row["exemplaire_code"] !== null) {
            $resultats[$code]["exemplaires"][] = [
                "nom" => $row["editeur"] ?? "Inconnu",
                "code" => $row["exemplaire_code"],
                "prix" => $row["prix"]
            ];
        }
    }
    echo json_encode(array_values($resultats), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;

} catch (PDOException $e) {
    echo json_encode(["error" => $e->getMessage()]);
    exit;
}
?>
