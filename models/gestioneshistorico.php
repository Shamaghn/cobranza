<?php
try {
include_once "config/config.php";
require_once "views/partes/js_tables.php";


try {
    // Crear una instancia de PDO
    $dbh = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


} catch (PDOException $e) {
    // Manejar cualquier excepción durante la conexión
    echo "Error de conexión: " . $e->getMessage();
}


$dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $query = "SELECT G.* FROM Gestiones G
    WHERE TRIM(G.Customer) = $c";
    $stmt = $dbh->query($query);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
      foreach ($results as $row) {
        echo "<tr>
            <td>{$row['Customer']}</td>
      <td>{$row['DesGestion']}</td>
      <td>{$row['FechaGestion']}</td>
      <td>{$row['UserGestion']}</td>
      <td>{$row['FechaCompromiso']}</td>      
              </tr>";
    }


} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

$dbh = null;
?>

