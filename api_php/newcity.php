<?php
    require_once("conn/connection.php");

    # codi PHP per mostrar els errors al browser
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        header('Content-Type: application/json; charset=utf-8');

        function sendJson($data, $status = 200) {
            http_response_code($status);
            echo json_encode($data, JSON_UNESCAPED_UNICODE);
            exit;
        }

        $ciutat      = trim($_POST['ciutat'] ?? '');
        $countrycode = trim($_POST['codi_pais'] ?? '');
        $district    = trim($_POST['district'] ?? '');
        $population  = (int) ($_POST['population'] ?? 0);

        if ($ciutat === '' || $countrycode === '' || $population < 1) {
            sendJson([
                'status'  => 'ERROR',
                'message' => 'Paràmetre obligatori: "ciutat", "pais" i "population"  .',
            ], 400);
        }

        $districtValor = $district !== '' ? $district : $ciutat;


        try {
            $pdo = new PDO('mysql:host=localhost;dbname=world;charset=utf8mb4', $usr, $clau, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);

            $stmt = $pdo->prepare('SELECT COUNT(*) FROM city WHERE Name = :name AND CountryCode = :code ');
            $stmt->bindValue(':name',  $ciutat,  PDO::PARAM_STR);
            $stmt->bindValue(':code',  $countrycode,  PDO::PARAM_STR);
            $stmt->execute();
            $ciutatExists = (int) $stmt->fetchColumn();

            $filasAfectadas = 0;
            $nouId = null;

            if ($ciutatExists === 0){

                $stmt = $pdo->prepare("INSERT INTO city (Name, CountryCode, District, Population) 
                    VALUES (:name,:code,:districte,:population)");
                
                $stmt->bindValue(':name', $ciutat, PDO::PARAM_STR);
                $stmt->bindValue(':code', $countrycode, PDO::PARAM_STR);
                $stmt->bindValue(':districte', $districtValor, PDO::PARAM_STR);
                $stmt->bindValue(':population', $population, PDO::PARAM_INT);

                $stmt->execute();
                $filasAfectadas = $stmt->rowCount();



                if ($filasAfectadas>0){
                    $nouId = (int) $pdo->lastInsertId();
                }         

            }
            sendJson([
                'status' => "OK",
                'exists' => $ciutatExists > 0,
                'affected_rows'   => $filasAfectadas,
                'inserted_id'     => $nouId,
            ]);

        } catch (PDOException $e) {
            error_log($e->getMessage()); // log intern
            sendJson(['success' => false, 'message' => 'Error en la base de datos: '.$e->getMessage() ], 500);
        }
    }else{
        
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
	<!-- Minified version -->
	 <link rel="stylesheet" href="https://unpkg.com/simpledotcss/simple.min.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Afegir una nova ciutat</title>
</head>
<body>
  <header>
    <h1>Api PHP</h1>
    <p>Afegir una nova ciutat</p>
  </header>

  <main>
	<details>
	<summary>Implementa un backend newcity.php que afegeixi una nova ciutat.</summary>
	<p>
		<ul>
			<li>Les dades s'enviaran per POST</li>
			<li>Cerca els paràmetres que calgui per fer l'INSERT.</li>
		</ul>
	</p>
	</details>

	<form method="post"> 	

		<p><label>Ingreś nova ciutat: </label><input type="text" name="ciutat"/></p>
<?php
    try {
        $pdo = new PDO('mysql:host=localhost;dbname=world;charset=utf8mb4', $usr, $clau, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);

        $stmt = $pdo->query('SELECT Code, Name FROM country;');


        echo '<p><label>Codigo país: </label><select name="codi_pais">';
        while( $registre = $stmt->fetch())
        {
            printf(
                '\t\t<option value="%s">%s</option>\n',
                htmlspecialchars($registre['Code']) ,
                htmlspecialchars($registre['Name'])
                );
        }
        echo '</select></p>';

    } catch (PDOException $e) {
        error_log($e->getMessage()); // log intern
        sendJson(['success' => false, 'message' => 'Error intern'], 500);
    }
        
        ?>
		<p><label>Distrito: </label><input type="text" name="district"/></p>
		<p><label>Population: </label><input type="number" min="1" name="population"/></p>
		
		<p><input type="submit"/></p>
	</form>

  </main>

  <footer>
    <p>Jane Smith's website.</p>
  </footer>
</body>
</html>

<?php
    }
?>