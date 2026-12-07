<?php 
require_once("conn/connection.php");
# codi PHP per mostrar els errors al browser
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>
<?php
// Enviem el header per avisar que el contingut és JSON
header('Content-Type: application/json; charset=utf-8');
 
// Desactivar buffering de sortida perquè les dades arribin al client a poc a poc
while (ob_get_level() > 0) ob_end_flush();
 
$pdo = new PDO('mysql:host=localhost;dbname=world;charset=utf8mb4', $usr, $clau, [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
    PDO::MYSQL_ATTR_USE_BUFFERED_QUERY => false, // ⚠️ clau per a streaming
]);
 
$stmt = $pdo->query('SELECT * FROM city');
 
echo '[';
$first = true;
while ($row = $stmt->fetch()) {
    if (!$first) echo ',';
    echo json_encode($row, JSON_UNESCAPED_UNICODE);
    $first = false;
    flush(); // enviar al client
}
echo ']';