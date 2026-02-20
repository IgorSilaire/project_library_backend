<?php
require_once "connexion.php";

if (!isset($_COOKIE['code_client'])) {
    echo "<p>Vous devez être connecté pour consulter votre panier.</p>";
    exit;
}

$code_client = intval($_COOKIE['code_client']);

try {
    $pdo = new PDO("pgsql:host=$host;dbname=$db", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->prepare("
        SELECT o.nom AS titre, ed.nom AS editeur, p.quantite, e.prix, e.code AS ex_code
        FROM panier p
        JOIN exemplaire e ON p.code_exemplaire = e.code
        JOIN ouvrage o ON e.code_ouvrage = o.code
        JOIN editeurs ed ON e.code_editeur = ed.code
        WHERE p.code_client = :code_client
    ");

    $stmt->execute([':code_client' => $code_client]);
    $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (!$articles) {
        echo "<div style='display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; margin-bottom: 15px; max-width: 1000px;'>
            <h3 style='margin: 0;'>Votre panier est vide.</h3>
            <div style='display: flex; gap: 10px;'>
                <button style='padding: 8px 16px;' onclick=\"fermerPanier()\">Fermer</button>
            </div>
          </div>";
    } else {
        $total = array_reduce($articles, function ($carry, $a) {
            return $carry + $a['prix'] * $a['quantite'];
        }, 0);

        echo "<div style='display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; margin-bottom: 15px; max-width: 1000px;'>
                <h3 style='margin: 0;'>Contenu du panier :</h3>
                <p style='margin: 0; font-weight: bold;'>Total : " . number_format($total, 2) . " €</p>
                <div style='display: flex; gap: 10px;'>
                    <button style='padding: 8px 16px;' onclick=\"commander()\">Commander</button>
                    <button style='padding: 8px 16px;' onclick=\"fermerPanier()\">Fermer</button>
                    <button style='padding: 8px 16px;' onclick=\"viderPanier()\">Vider le panier</button>
                </div>
              </div>";

        echo "<table style='border-collapse: collapse; width: 100%; max-width: 1000px; table-layout: fixed;' border='1' cellpadding='10'>";
        echo "<thead style='background-color: #222; color: #fff;'>
                <tr>
                    <th style='width: 30%; text-align: left;'>Titre</th>
                    <th style='width: 20%; text-align: left;'>Éditeur</th>
                    <th style='width: 10%; text-align: center;'>Quantité</th>
                    <th style='width: 10%; text-align: right;'>Prix</th>
                    <th style='width: 20%; text-align: right;'>Sous-total</th>
                    <th style='width: 10%; text-align: center;'>Action</th>
                </tr>
              </thead>";
        echo "<tbody>";

        foreach ($articles as $a) {
            $sous_total = $a['prix'] * $a['quantite'];
            echo "<tr>";
            echo "<td style='text-align: left;'>" . htmlspecialchars($a['titre']) . "</td>";
            echo "<td style='text-align: left;'>" . htmlspecialchars($a['editeur']) . "</td>";
            echo "<td style='text-align: center;'>" . $a['quantite'] . "</td>";
            echo "<td style='text-align: right;'>" . number_format($a['prix'], 2) . " €</td>";
            echo "<td style='text-align: right;'>" . number_format($sous_total, 2) . " €</td>";
            echo "<td style='text-align: center;'>
                    <button style='padding: 6px 12px; font-size: 0.9em; background-color: #3b82f6; color: white; border: none; border-radius: 5px; cursor: pointer;' onclick=\"retirerDuPanier(" . $a['ex_code'] . ")\">Retirer</button>
                  </td>";
            echo "</tr>";
        }

        echo "</tbody></table>";
    }

} catch (PDOException $e) {
    echo "<p>Erreur serveur : " . $e->getMessage() . "</p>";
}
?>
