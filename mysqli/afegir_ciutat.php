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
	if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        ?>
        <form method="post">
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

            echo '<p><label>País: </label><select name="codi_pais">';
            $option = '\t\t<option value="%s" %s>%s</option>\n';
            
            # (3.2) Bucle while
            while( $registre = mysqli_fetch_assoc($resultat))
            {
                printf($option,$registre['CountryCode'],null ,$registre['Name']);
            }
            
            echo '</select></p> ';
        ?>

            <p><label>Ingrés nova ciutat: </label><input type="text" name="nom_ciutat"/></p>
            <p><label>Population: </label><input type="number" min="1" name="poblacio"/></p>
            <p><input type="submit" value="Tramet la consulta"/></p>
        
        </form>

 	<?php

    }else{
        $ciutat = mysqli_real_escape_string($conn,trim($_POST['nom_ciutat']) ?? '');
        $poblacio = (int) ($_POST['poblacio'] ?? 0);
        $codi_pais = trim($_POST['codi_pais']) ?? '';

        // Controlo si la ciudad existe.
        mysqli_select_db($conn, 'world');
        $resultat = mysqli_query($conn, "SELECT COUNT(*) as total FROM city WHERE Name='$ciutat' and CountryCode='$codi_pais'");
        
        // Control d'errors 
        if (!$resultat) {
            $message  = 'Consulta invàlida: ' . mysqli_error($conn) . "\n";
            $message .= 'Consulta realitzada: ' . $consulta;
            echo "<div class='".$message."'>$message</div>";
            return;
        }
        $fila = mysqli_fetch_assoc($resultat);
        $total = (int) $fila['total'];
        mysqli_free_result($resultat);

        if ($total > 0){
            echo "<div>Aquesta ciutat ja existeix en aquest país</div>";
            echo '<div><a href="">Tornar a l\'inici</a></div>';
            
        }else{

            $consulta = "INSERT INTO city (Name, CountryCode, District, Population)  
                VALUES ('".$ciutat."','".$codi_pais."','".$ciutat."',$poblacio)";

            $resultat = mysqli_query($conn, $consulta);
                        // Control d'errors 
            if (!$resultat) {
                $message  = 'Insert invàlid: ' . mysqli_error($conn) . "\n";
                $message .= 'Consulta realitzada: ' . $consulta;
                die($message);
            }
            if (mysqli_affected_rows($conn)>0){
                echo "<div>Ciutat afegida correctament</div>";
                echo '<div><a href="">Tornar a l\'inici</a></div>';
            }
        }
    }
 	?>			
  </main>

  <footer>
    <p>MaxL.</p>
  </footer>
</body>
</html>