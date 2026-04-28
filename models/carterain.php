<?php
try {
require_once "config/config.php";
require_once "views/partes/js_tables.php";


    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $query = "SELECT customer, factura, mora, saldo, contrato
    FROM carterainternamovil";
    $stmt = $dbh->query($query);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
  
      foreach ($results as $row) {
        echo "<tr>
                <td>{$row['customer']}</td>
                <td>{$row['mora']}</td>
                <td>{$row['saldo']}</td>
                <td>{$row['contrato']}</td>
               </tr>";
    }

    echo "</table>";
} catch (PDOException $e) {
    // Manejar cualquier excepción durante la conexión o consulta
    echo "Error: " . $e->getMessage();
}
?>
