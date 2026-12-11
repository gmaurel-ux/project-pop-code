<?php
// ============================================================
// Récupère les langages depuis l'API et les injecte dans la
// table SQL `language`.
// ============================================================

$apiUrl = getenv('API_URL') ?: 'http://localhost:3000/api/languages';

$dbHost = getenv('DB_HOST') ?: 'localhost';
$dbUser = getenv('DB_USER') ?: 'root';
$dbPass = getenv('DB_PASSWORD') ?: '';
$dbName = getenv('DB_NAME') ?: 'langages_game';

header('Content-Type: text/html; charset=utf-8');

echo '<!DOCTYPE html><html lang="fr"><head><meta charset="UTF-8">';
echo '<title>Injection SQL des langages</title></head><body>';
echo '<h1>Injection des langages dans la table SQL</h1>';

// 1) Récupération des données depuis l'API
$ch = curl_init($apiUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);
$body = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode !== 200 || $body === false) {
    echo '<p style="color:red">Erreur: impossible de récupérer les données depuis l\'API (' . htmlspecialchars($apiUrl) . ').</p>';
    echo '</body></html>';
    exit;
}

$languages = json_decode($body, true);
if (!is_array($languages)) {
    echo '<p style="color:red">Erreur: réponse API invalide.</p>';
    echo '</body></html>';
    exit;
}

echo '<p>API : <code>' . htmlspecialchars($apiUrl) . '</code> — ' . count($languages) . ' langage(s) reçu(s).</p>';

// 2) Connexion à la base de données
try {
    $pdo = new PDO(
        "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4",
        $dbUser,
        $dbPass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    echo '<p style="color:red">Erreur de connexion SQL : ' . htmlspecialchars($e->getMessage()) . '</p>';
    echo '</body></html>';
    exit;
}

// 3) Injection (INSERT) de chaque langage dans la table `language`
$stmt = $pdo->prepare('INSERT IGNORE INTO language (name) VALUES (?)');

$inseres = 0;
$existants = 0;
foreach ($languages as $lang) {
    $name = $lang['name'] ?? null;
    if (!$name) {
        continue;
    }
    $stmt->execute([$name]);
    if ($stmt->rowCount() > 0) {
        $inseres++;
    } else {
        $existants++;
    }
}

echo '<h2>Résultat de l\'injection</h2>';
echo '<ul>';
echo '<li>' . $inseres . ' langage(s) inséré(s).</li>';
echo '<li>' . $existants . ' langage(s) déjà présent(s).</li>';
echo '</ul>';

// 4) Vérification : relire la table
$rows = $pdo->query('SELECT language_id, name FROM language ORDER BY name')->fetchAll(PDO::FETCH_ASSOC);
echo '<h2>Contenu de la table <code>language</code> (' . count($rows) . ' ligne(s))</h2>';
echo '<table border="1" cellpadding="4" cellspacing="0">';
echo '<tr><th>language_id</th><th>name</th></tr>';
foreach ($rows as $row) {
    echo '<tr><td>' . htmlspecialchars($row['language_id']) . '</td><td>' . htmlspecialchars($row['name']) . '</td></tr>';
}
echo '</table>';

echo '</body></html>';