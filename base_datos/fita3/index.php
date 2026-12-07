<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
	<!-- Minified version -->
	 <link rel="stylesheet" href="https://unpkg.com/simpledotcss/simple.min.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fita 3 : consultes d'una sola taula</title>
</head>
<body>
  <header>
    <h1>Accés a dades</h1>
    <p>Fita 3 : consultes d'una sola taula</p>
  </header>

  <main>
	
	<form method="post">
		<p><label>3.0 Filtrar per texte :</label><input type="radio" id="filtre" name="opcio" value="text"/></p>
		<p><label>Filtre:</label><input type="text" name="filtre-texte"></p>
		<p><label>3.1 Filtrar per nombre d'habitànts</label><input type="radio" id="filtre" name="opcio" value="nombre"/></p>
		<p><label>Nombre d'habitànts: </label>Des de <input type="text" name="nombreinici"> fins <input type="text" name="nombrefi"></p>
		<p><label>3.2 Filtrar per nom de la llengua</label><input type="radio" id="filtre" name="opcio" value="llengua"/></p>
		<p><label>Nom de la llengua: </label><input type="text" name="filtre-llengua"></p>
		
		<input type="submit">
	</form>

	<?php
	 

	$resultat = null;
	$opcio = $_POST['opcio'] ?? '';
	$filtreText = trim($_POST['filtre-texte'] ?? '');
    $filtreLlengua = trim($_POST['filtre-llengua'] ?? '');
	$nombreinici = trim($_POST['nombreinici'] ?? '');
	$nombrefi = trim($_POST['nombrefi'] ?? '');

	if ($_SERVER['REQUEST_METHOD'] === 'POST' && $opcio !== '') {

		if ($opcio === 'text' && $filtreText !== ''){
			$consulta = "SELECT * FROM city WHERE name like '%$filtreText%';";
		} elseif ($opcio === 'llengua' && $filtreLlengua !== '') {
			$consulta = "SELECT distinct Language as llengua, 
				CASE IsOfficial WHEN 'T' THEN '[OFICIAL]' ELSE '' END as status 
				FROM countrylanguage WHERE Language LIKE '%$filtreLlengua%';";
		} elseif ($opcio === 'nombre' && $nombreinici !== '') {
			$consulta = "SELECT * FROM city WHERE Population > $nombreinici";
			if(!empty($nombrefi)){
				$consulta =  $consulta." AND Population < $nombrefi";
			}
			$consulta =  $consulta." order by Population desc;";
		}
	
		# (1.1) Connectem a MySQL (host,usuari,contrassenya)
		$conn = mysqli_connect('localhost','elmachi','xxxxxxxxxx');

		# (1.2) Triem la base de dades amb la que treballarem
		mysqli_select_db($conn, 'world');

		# (2.1) creem el string de la consulta (query)
		//$consulta = "SELECT * FROM city WHERE name like '%$filtre%';";
		//echo $consulta;

		# (2.2) enviem la query al SGBD per obtenir el resultat
		$resultat = mysqli_query($conn, $consulta);

		# (2.3) si no hi ha resultat (0 files o bé hi ha algun error a la sintaxi)
		#     posem un missatge d'error i acabem (die) l'execució de la pàgina web
		if (!$resultat) {
				$message  = 'Consulta invàlida: ' . mysqli_error($conn) . "\n";
				$message .= 'Consulta realitzada: ' . $consulta;
				die($message);
		}


	}


 	?>
 
 	<!-- (3.1) aquí va la taula HTML que omplirem amb dades de la BBDD -->
 	<table><tbody>

 	<?php


	
	if ($opcio === 'text' || $opcio === 'nombre'){
		//<!-- la capçalera de la taula l'hem de fer nosaltres -->
		echo '<thead><td colspan="4" align="center" bgcolor="cyan">Llistat de ciutats</td></thead>';

 		# (3.2) Bucle while
 		while( $registre = mysqli_fetch_assoc($resultat) )
 		{
 			# els \t (tabulador) i els \n (salt de línia) son perquè el codi font quedi llegible
  
 			# (3.3) obrim fila de la taula HTML amb <tr>
 			echo "\t<tr>\n";
 
 			# (3.4) cadascuna de les columnes ha d'anar precedida d'un <td>
 			#	després concatenar el contingut del camp del registre
 			#	i tancar amb un </td>
 			echo "\t\t<td>".$registre["Name"]."</td>\n";
 			echo "\t\t<td>".$registre['CountryCode']."</td>\n";
 			echo "\t\t<td>".$registre["District"]."</td>\n";
 			echo "\t\t<td>".$registre['Population']."</td>\n";
 
 			# (3.5) tanquem la fila
 			echo "\t</tr>\n";
 		}
	}
		


 	?>

 	<?php
	if ($opcio == 'llengua'){
	
		//<!-- la capçalera de la taula l'hem de fer nosaltres -->
		echo '<thead><td colspan="2" align="center" bgcolor="cyan">Llistat de llengues</td></thead>';

 		# (3.2) Bucle while
 		while( $registre = mysqli_fetch_assoc($resultat) )
 		{
 			# els \t (tabulador) i els \n (salt de línia) son perquè el codi font quedi llegible
  
 			# (3.3) obrim fila de la taula HTML amb <tr>
 			echo "\t<tr>\n";
 
 			# (3.4) cadascuna de les columnes ha d'anar precedida d'un <td>
 			#	després concatenar el contingut del camp del registre
 			#	i tancar amb un </td>
 			echo "\t\t<td>".$registre["llengua"]."</td>\n";
 			echo "\t\t<td>".$registre['status']."</td>\n";
 
 			# (3.5) tanquem la fila
 			echo "\t</tr>\n";
 		}
	}

 	?>
  	<!-- (3.6) tanquem la taula -->
  </tbody>
 	</table>	
  </main>

  <footer>
    <p>MaxL.</p>
  </footer>
</body>
</html>