<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
	<!-- Minified version -->
	 <link rel="stylesheet" href="https://unpkg.com/simpledotcss/simple.min.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercici 4.2 Menú de selecció múltiple amb checkbox.</title>
</head>
<body>
  <header>
    <h1>Fita 4 : menú de selecció</h1>
    <p>Exercici 4.2 Menú de selecció múltiple amb checkbox.</p>
  </header>

  <main>
	
	<?php
	
	
	
	if (isset($_POST["region"]) && is_array($_POST["region"])){

		$arr_continent = $_POST['region'] ?? '';
    
    }


		
		
		# (1.1) Connectem a MySQL (host,usuari,contrassenya)
		$conn = mysqli_connect('localhost','elmachi','xxxxxxxxxx');

		# (1.2) Triem la base de dades amb la que treballarem
		mysqli_select_db($conn, 'world');

		
		# Obtenir regions

		$regiones = "SELECT distinct Continent FROM country;";

		# (2.2) enviem la query al SGBD per obtenir el resultat
		$resultat_reg = mysqli_query($conn, $regiones);

		# (2.3) si no hi ha resultat (0 files o bé hi ha algun error a la sintaxi)
		#     posem un missatge d'error i acabem (die) l'execució de la pàgina web
		if (!$resultat_reg) {
				$message  = 'Consulta invàlida: ' . mysqli_error($conn) . "\n";
				$message .= 'Consulta realitzada: ' . $consulta;
				die($message);
		}
		echo '<fieldset><legend>Selecciona el continent:</legend><div><form method="post">';
	
		$radio_b = '<p><input type="checkbox" id="continent" name="region[]" value="%s" %s/><label for="text">%s</label></p>';
 		
		# (3.2) Bucle while
 		while( $registre = mysqli_fetch_assoc($resultat_reg))
 		{
			$continent = $registre['Continent'];
			if (is_array($arr_continent) && in_array(trim($continent), $arr_continent)){
				printf($radio_b,$continent,"checked",$continent);
			}else{
				printf($radio_b,$continent,null ,$continent);	
			}
 		}
		
		echo '<input type="submit" value="Tramet la consulta"/></form></div></fieldset>';
		

	if (isset($_POST["region"]) && is_array($_POST["region"])){

		$regions = $_POST['region'];

		


		$consulta = "SELECT * FROM country WHERE";

		for ($i = 0; $i < count($regions); $i++) {
			if ($i==0){
				$consulta = $consulta . " Continent='$regions[$i]'";
			}else{
				$consulta = $consulta . " OR Continent='$regions[$i]'";
			}
			
		}

		$resultat_paisos = mysqli_query($conn, $consulta);

		echo '<table><thead><td align="center" bgcolor="cyan">Llistat de Països</td></thead>';

			while( $registre = mysqli_fetch_assoc($resultat_paisos) )
			{
				echo "\t<tr>\n";
	
				echo "\t\t<td>".$registre["Name"]."</td>\n";
	
				echo "\t</tr>\n";
			}
			echo "</table>";
		}
	

 	?>	
  </main>

  <footer>
    <p>MaxL.</p>
  </footer>
</body>
</html>