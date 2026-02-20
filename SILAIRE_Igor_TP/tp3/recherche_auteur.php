<?php
require_once "connexion.php";

if (!isset($_GET['recherche'])) {
    echo "<p>Paramètre manquant.</p>";
    exit;
}

$recherche = $_GET['recherche'];

try {
    $pdo = new PDO("pgsql:host=$host;dbname=$db", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->prepare("
        SELECT code, nom, prenom 
        FROM auteurs 
        WHERE nom ILIKE :recherche OR prenom ILIKE :recherche
        ORDER BY nom
    ");
    $stmt->execute([':recherche' => "%$recherche%"]);
    $resultats = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (count($resultats) === 0) {
        echo "<p>Aucun auteur trouvé.</p>";
    } else {
        echo "<ul>";
        foreach ($resultats as $auteur) {
            echo "<li>
                <a href='#' onclick='document.getElementById(\"codeAuteur\").value = " . $auteur['code'] . "; searchBookByAuthor();'>
                    " . htmlspecialchars($auteur['prenom']) . " <strong>" . htmlspecialchars($auteur['nom']) . "</strong>
                </a>
            </li>";
        }
        echo "</ul>";
    }

} catch (PDOException $e) {
    echo "<p>Erreur base de données : " . $e->getMessage() . "</p>";
}
?>
