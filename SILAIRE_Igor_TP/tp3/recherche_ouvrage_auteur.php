<?php
require_once "connexion.php";

if (!isset($_GET['code'])) {
    echo "<p>Code auteur manquant.</p>";
    exit;
}

$code = intval($_GET['code']);

try {
    $pdo = new PDO("pgsql:host=$host;dbname=$db", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->prepare("
        SELECT o.code, o.nom AS titre, e.code AS ex_code, ed.nom AS editeur_nom, e.prix
        FROM ouvrage o
        JOIN ecrit_par ep ON ep.code_ouvrage = o.code
        LEFT JOIN exemplaire e ON o.code = e.code_ouvrage
        LEFT JOIN editeurs ed ON e.code_editeur = ed.code
        WHERE ep.code_auteur = :code
        ORDER BY o.nom
    ");
    $stmt->execute([':code' => $code]);
    $resultats = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (!$resultats) {
        echo "<p>Aucun ouvrage trouvé pour cet auteur.</p>";
    } else {
        $groupes = [];

        foreach ($resultats as $row) {
            $code_ouvrage = $row['code'];
            if (!isset($groupes[$code_ouvrage])) {
                $groupes[$code_ouvrage] = [
                    'titre' => $row['titre'],
                    'exemplaires' => []
                ];
            }
            if ($row['ex_code']) {
                $groupes[$code_ouvrage]['exemplaires'][] = [
                    'ex_code' => $row['ex_code'],
                    'editeur' => $row['editeur_nom'],
                    'prix' => $row['prix']
                ];
            }
        }

        echo "<h3>Ouvrages écrits par l’auteur :</h3><ul>";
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
