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
	
		mysqli_select_db($conn, 'world');                       // seleccionar la BD
		$consulta = "SELECT distinct c.CountryCode, p.Name FROM country p JOIN city c ON p.Code=c.CountryCode;";                      // query string
		$resultat = mysqli_query($conn, $consulta);             // executar consulta

		// Control d'errors 
		if (!$resultat) {
		$message  = 'Consulta invàlida: ' . mysqli_error($conn) . "\n";
		$message .= 'Consulta realitzada: ' . $consulta;
		die($message);
		}

 		echo '<form method="post" action="results.php"><select name="codi_pais">';
		$option = '\t\t<option value="%s" %s>%s</option>\n';
		
 		while( $registre = mysqli_fetch_assoc($resultat))
 		{
			printf($option,$registre['CountryCode'],null ,$registre['Name']);
 		}
		
		echo '</select>  <input type="submit" value="Tramet la consulta"/></form>';
	?>
 
 	<table><tbody>


 	<?php

while( $registre = mysqli_fetch_assoc($resultat) )
 		{
 			echo "\t<tr>\n";
			echo "\t\t<td>".$registre["Code"]."</td>\n";
			echo "\t\t<td>".$registre["Name"]."</td>\n";
 			echo "\t</tr>\n";
 		}
 	?>
 	</table>	
			
  </main>

  <footer>
    <p>MaxL.</p>
  </footer>
</body>
</html>