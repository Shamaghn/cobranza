<?php
try {
require_once "config/config.php";
require_once "views/partes/js_tables.php";


    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $query = "SELECT  p.BILLCYCLE AS CICLO, COUNT(CUSTOMER_ID) AS CANTIDAD from asignacionmovil p
    GROUP BY BILLCYCLE";
    $stmt = $dbh->query($query);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
  
      foreach ($results as $row) {
        echo "<tr>
          
                <td>{$row['CICLO']}</td>
                <td>{$row['CANTIDAD']}</td>
               </tr>";
    }

    echo "</table>";
} catch (PDOException $e) {
    // Manejar cualquier excepción durante la conexión o consulta
    echo "Error: " . $e->getMessage();
}
?>
