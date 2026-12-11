<?php
try {
$base = new PDO(
'mysql:host=127.0.0.1;dbname=Language;charset=utf8mb4', 'root', ''
);

$base->setAttribute(
PDO::ATTR_ERRMODE,
PDO::ERRMODE_EXCEPTION
);

$reponse = $base->query("SELECT * FROM Lang");
$langages = $reponse->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
die('ERREUR DE CONNEXION : ' . $e->getMessage());
}
?>