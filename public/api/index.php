<?php // GET ?route=languages | ?route=language&name=c%23
require __DIR__ . '/../../src/bootstrap.php';
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
function out($d, int $c = 200)
{
  http_response_code($c);
  echo json_encode($d, JSON_UNESCAPED_UNICODE);
  exit;
}
try {
  switch ($_GET['route'] ?? '') {
    case 'languages':
      out(Languages::active());
    case 'language':
      $l = Languages::byName($_GET['name'] ?? '');
      $l ? out($l) : out(['error' => 'Langage introuvable'], 404);
    default:
      out(['error' => 'Route inconnue'], 404);
  }
} catch (Throwable $e) {
  out(['error' => 'Erreur serveur'], 500);
}
