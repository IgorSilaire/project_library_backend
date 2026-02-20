<?php
$host = 'localhost'; 
$db = 'livres'; 
$user = 'postgres';
$password = 'passwordpostgres';

try {

    $pdo = new PDO("pgsql:host=$host;dbname=$db", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if (isset($_GET['recherche'])) {
        $recherche = '%' . $_GET['recherche'] . '%';
        $stmt = $pdo->prepare("SELECT * FROM auteurs WHERE nom LIKE :recherche");
        $stmt->bindParam(':recherche', $recherche, PDO::PARAM_STR);
        $stmt->execute();


        $resultats = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($resultats as $auteur) {
            echo "<p>" . htmlspecialchars($auteur['nom']) . "</p>";
        }
    }
} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage();
}
?>
