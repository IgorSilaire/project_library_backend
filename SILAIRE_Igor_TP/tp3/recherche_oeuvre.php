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
        SELECT o.code, o.nom AS titre, e.code AS ex_code, ed.nom AS editeur_nom, e.prix
        FROM ouvrage o
        LEFT JOIN exemplaire e ON o.code = e.code_ouvrage
        LEFT JOIN editeurs ed ON e.code_editeur = ed.code
        WHERE o.nom ILIKE :recherche
        ORDER BY o.nom
    ");
    $stmt->execute([':recherche' => "%$recherche%"]);
    $resultats = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (count($resultats) === 0) {
        echo "<p>Aucun ouvrage trouvé.</p>";
    } else {
        $groupes = [];

        foreach ($resultats as $row) {
            $code = $row['code'];
            if (!isset($groupes[$code])) {
                $groupes[$code] = [
                    'titre' => $row['titre'],
                    'exemplaires' => []
                ];
            }
            if ($row['ex_code']) {
                $groupes[$code]['exemplaires'][] = [
                    'ex_code' => $row['ex_code'],
                    'editeur' => $row['editeur_nom'],
                    'prix' => $row['prix']
                ];
            }
        }

        echo "<ul>";
        foreach ($groupes as $ouvrage) {
            echo "<li><em>" . htmlspecialchars($ouvrage['titre']) . "</em>";
            if (!empty($ouvrage['exemplaires'])) {
                echo "<ul>";
                foreach ($ouvrage['exemplaires'] as $ex) {
                    echo "<li>Éditeur : " . htmlspecialchars($ex['editeur']) .
                         " – Prix : " . number_format($ex['prix'], 2) . "€ " .
                         "<a href='#' onclick='return ajouter_panier_event(event, " . $ex['ex_code'] . ")'>[ajouter au panier]</a></li>";
                }
                echo "</ul>";
            } else {
                echo " (aucun exemplaire disponible)";
            }
            echo "</li>";
        }
        echo "</ul>";
    }

} catch (PDOException $e) {
    echo "<p>Erreur base de données : " . $e->getMessage() . "</p>";
}
?>
