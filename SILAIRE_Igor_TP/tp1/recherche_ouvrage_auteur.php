<?php
$host = 'localhost';
$db = 'livres'; 
$user = 'postgres';
$password = 'passwordpostgres';

try {
    $pdo = new PDO("pgsql:host=$host;dbname=$db", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


    if (isset($_GET['code_auteur']) && !empty($_GET['code_auteur'])) {
        $codeAuteur = $_GET['code_auteur'];

        $stmt = $pdo->prepare("
            SELECT o.nom AS titre, o.parution 
            FROM ouvrage o
            JOIN ecrit_par e ON o.code = e.code_ouvrage
            WHERE e.code_auteur = :codeAuteur
        ");
        $stmt->bindParam(':codeAuteur', $codeAuteur, PDO::PARAM_INT);
        $stmt->execute();

        $resultats = $stmt->fetchAll(PDO::FETCH_ASSOC);

         if (!empty($resultats)) {
            foreach ($resultats as $ouvrage) {
                echo "<p>" . htmlspecialchars($ouvrage['titre']) . " (Parution : " . $ouvrage['parution'] . ")</p>";
            }
        } else {
            echo "<p>Aucun ouvrage trouvé pour cet auteur.</p>";
        }
    } else {
        echo "<p>Veuillez entrer un code auteur pour rechercher.</p>";
    }
} catch (PDOException $e) {
    echo "Erreur de connexion à la base de données : " . $e->getMessage();
}
?>
