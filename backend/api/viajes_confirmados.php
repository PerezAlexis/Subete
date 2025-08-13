<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../src/db.php';
header('Content-Type: application/json');

try {
  $total = $pdo->query("SELECT COUNT(*) FROM viajes WHERE Estado = 'Confirmado'")->fetchColumn();
  echo json_encode(['total' => $total]);
} catch (PDOException $e) {
  echo json_encode(['error' => $e->getMessage()]);
}
?>
