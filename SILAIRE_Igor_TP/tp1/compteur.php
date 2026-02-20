<?php
$file = 'compteur.txt'; 

if (!file_exists($file)) {
    file_put_contents($file, 0);
}

if (!isset($_COOKIE['visite'])) {
    $visites = (int)file_get_contents($file); 
    $visites++; 
    file_put_contents($file, $visites); 
    setcookie('visite', 'true', time() + 3600); 
} else {
    $visites = (int)file_get_contents($file);
}

echo $visites;
?>
