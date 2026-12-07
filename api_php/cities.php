<?php
header('Content-Type: application/json; charset=utf-8');
 
function sendJson($data, $status = 200) {
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}
 
// Llegir paràmetres de la query string.
// Valors per defecte:
//    * page = 1
//    * perPage = 20
$page    = max(1, (int)($_GET['page'] ?? 1));
$perPage = min(100, max(1, (int)($_GET['per_page'] ?? 20))); // límit dur de 100
$offset  = ($page - 1) * $perPage;
 
try {
    $pdo = new PDO('mysql:host=localhost;dbname=world;charset=utf8mb4', $usr, $clau, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
 
    // Comptar total per fer càlculs
    $total = (int)$pdo->query('SELECT COUNT(*) FROM city')->fetchColumn();
 
    $stmt = $pdo->prepare(
        'SELECT *
         FROM city
         ORDER BY id
         LIMIT :limit OFFSET :offset'
    );
    // IMPORTANT: LIMIT/OFFSET s'han de vincular com a INT, no com a string
    $stmt->bindValue(':limit',  $perPage, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset,  PDO::PARAM_INT);
    $stmt->execute();
 
    // Carreguem totes les dades en RAM
    $rows = $stmt->fetchAll();
 
    sendJson([
        'status' => "OK",
        'data'    => $rows,
        'meta'    => [
            'page'        => $page,
            'per_page'    => $perPage,
            'total'       => $total,
            'total_pages' => (int)ceil($total / $perPage),
        ],
    ]);
 
} catch (PDOException $e) {
    error_log($e->getMessage()); // log intern
    sendJson(['success' => false, 'message' => 'Error intern'], 500);
}