<?php
$host = 'localhost';
$db = 'livres'; 
$user = 'postgres';
$password = 'passwordpostgres';

try {
    $pdo = new PDO("pgsql:host=$host;dbname=$db", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


    if (isset($_GET['recherche']) && !empty($_GET['recherche'])) {
        $recherche = '%' . $_GET['recherche'] . '%';


        $stmt = $pdo->prepare("SELECT * FROM ouvrage WHERE nom LIKE :recherche");
        $stmt->bindParam(':recherche', $recherche, PDO::PARAM_STR);
        $stmt->execute();

        // Récupérer les résultats
        $resultats = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Afficher les résultats sous forme de liste HTML
        if (!empty($resultats)) {
            foreach ($resultats as $ouvrage) {
                echo "<p>" . htmlspecialchars($ouvrage['nom']) . " (Parution : " . $ouvrage['parution'] . ")</p>";
            }
        } else {
            echo "<p>Aucun ouvrage trouvé.</p>";
        }
    } else {
        echo "<p>Veuillez entrer un mot-clé pour rechercher.</p>";
    }
} catch (PDOException $e) {
    echo "Erreur de connexion à la base de données : " . $e->getMessage();
}
?>
