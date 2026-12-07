<?php
require_once("conn/connection.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
	<!-- Minified version -->
	 <link rel="stylesheet" href="https://unpkg.com/simpledotcss/simple.min.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Filtre de ciutats per país</title>
</head>
<body>
  <header>
    <h1>Filtre de ciutats per país</h1>
    <p></p>
  </header>

  <main>
	<?php

    $countryCode = trim($_POST['codi_pais'] ?? '');
    
    mysqli_select_db($conn, 'world');                       // seleccionar la BD
    $consulta = "SELECT c.Name as city, p.Name as country, c.District, c.Population FROM country p JOIN city c ON p.Code=c.CountryCode WHERE c.CountryCode='$countryCode';"; 

    $resultat = mysqli_query($conn, $consulta);             // executar consulta

    // Control d'errors 
    if (!$resultat) {
        $message  = 'Consulta invàlida: ' . mysqli_error($conn) . "\n";
        $message .= 'Consulta realitzada: ' . $consulta;
        die($message);
    }

    ?>
    <table>
        <tbody>
    <?php
    while( $registre = mysqli_fetch_assoc($resultat) )
    {
        echo "\t<tr>\n";       
        echo "\t\t<td>".$registre["city"]."</td>\n";
        echo "\t\t<td>".$registre['country']."</td>\n";
        echo "\t\t<td>".$registre["District"]."</td>\n";
        echo "\t\t<td>".$registre['Population']."</td>\n";
        echo "\t</tr>\n";
    }	
    ?>
        </tbody>
    </table>	
                
  </main>

  <footer>
    <p>MaxL.</p>
  </footer>
</body>
</html>