<?php
    require_once("conn/connection.php");

	if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
	<!-- Minified version -->
	 <link rel="stylesheet" href="https://unpkg.com/simpledotcss/simple.min.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cerca Api PHP</title>
</head>
<body>
  <header>
    <h1>Api PHP</h1>
    <p>Cerca per name de ciutat i/o per país</p>
  </header>

  <main>
	<details>
	<summary>Implementa un backend search.php que cerqui ciutats.</summary>
	<p>
		<ul>
			<li>Les dades s'enviaran per POST</li>
			<li>Paràmetres:
				<ul>
					<li>name: cerca parcial per nom de ciutat</li>
					<li>country: cerca parcial per nom de país</li>
				</ul>
			</li>
		</ul>
	</p>
	</details>
    


	<form method="post">
		<p><strong>Cerca</strong></p>
		<p><label>Ciutat :</label><input type="text" name="ciutat"/></p>
		<p><label>País :</label><input type="text" name="pais"/></p>

		<input type="submit"/>
	</form>


  </main>

  <footer>
    <p>Jane Smith's website.</p>
  </footer>
</body>
</html>




<?php
}else{
        
    header('Content-Type: application/json; charset=utf-8');

    function sendJson($data, $status = 200) {
        http_response_code($status);
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }



    # codi PHP per mostrar els errors al browser
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);



    // Llegir paràmetres de la query string.
    // Valors per defecte:
    //    * page = 1
    //    * perPage = 20
    $ciutat = trim($_POST['ciutat'] ?? '');
    $pais   = trim($_POST['pais'] ?? '');

    if ($ciutat === '' && $pais === '') {
        sendJson([
            'status'  => 'ERROR',
            'message' => 'Paràmetre obligatori: "ciutat" o "pais".',
        ], 400);
    }

    $page    = max(1, (int)($_GET['page'] ?? 1));
    $perPage = min(100, max(1, (int)($_GET['per_page'] ?? 20))); // límit dur de 100
    $offset  = ($page - 1) * $perPage;

    try {
        $pdo = new PDO('mysql:host=localhost;dbname=world;charset=utf8mb4', $usr, $clau, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::MYSQL_ATTR_USE_BUFFERED_QUERY => true, 
        ]);

        if (!empty($ciutat) && !empty($pais)) {

            $term_ciutat = '%' . $ciutat . '%';
            $term_pais   = '%' . $pais . '%';

            $stmt = $pdo->prepare(
                'SELECT c.* FROM city c JOIN country p ON c.CountryCode=p.Code 
                WHERE c.Name LIKE :name OR p.Name LIKE :country');
            $stmt->bindValue(':name',  $term_ciutat,  PDO::PARAM_STR);
            $stmt->bindValue(':country',  $term_pais,  PDO::PARAM_STR);
            $stmt->execute();
            $total = (int) $stmt->fetchColumn();

            $stmt = $pdo->prepare(
                'SELECT c.*
                FROM city c JOIN country p ON c.CountryCode=p.Code
                where c.Name LIKE :name OR p.Name LIKE :country
                ORDER BY c.id
                LIMIT :limit OFFSET :offset'
            );
            $stmt->bindValue(':name',    $term_ciutat,    PDO::PARAM_STR);
            $stmt->bindValue(':country', $term_pais,    PDO::PARAM_STR);

        }elseif (!empty($ciutat)) {

            $term_ciutat = '%' . $ciutat . '%';

            $stmt = $pdo->prepare('SELECT COUNT(ID) FROM city WHERE Name LIKE :name');
            $stmt->bindValue(':name',    $term_ciutat,    PDO::PARAM_STR);
            $stmt->execute();
            $total = (int) $stmt->fetchColumn();

            $stmt = $pdo->prepare(
                'SELECT * FROM city c WHERE Name LIKE :name ORDER BY id LIMIT :limit OFFSET :offset'
            );
            $stmt->bindValue(':name',    $term_ciutat,    PDO::PARAM_STR);
            
            
        }elseif (!empty($pais)) {
            $term_pais   = '%' . $pais . '%';

            $stmt = $pdo->prepare(
                'SELECT COUNT(c.id) FROM city c JOIN country p ON c.CountryCode=p.Code 
                WHERE p.Name LIKE :country');
            $stmt->bindValue(':country',  $term_pais,  PDO::PARAM_STR);
            $stmt->execute();
            $total = (int) $stmt->fetchColumn();

            $stmt = $pdo->prepare(
                'SELECT c.*
                FROM city c JOIN country p ON c.CountryCode=p.Code
                where p.Name LIKE :country
                ORDER BY c.id
                LIMIT :limit OFFSET :offset'
            );
            $stmt->bindValue(':country',  $term_pais,  PDO::PARAM_STR);
        }

        // IMPORTANT: LIMIT/OFFSET s'han de vincular com a INT, no com a string
        $stmt->bindValue(':limit',   $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset',  $offset,  PDO::PARAM_INT);
        $stmt->execute();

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
}