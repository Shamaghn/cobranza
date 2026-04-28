<?php
try {
require_once "config/config.php";
require_once "views/partes/js_tables.php";


    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $query = "SELECT 
    A.CUSTOMER_ID, 
    CAST(A.SALDO_REAL AS FLOAT) AS SREAL, 
    CAST(A.PAGO AS FLOAT) AS PAG,
    CONCAT('%', CAST(CAST((A.PAGO / A.SALDO_REAL) * 100 AS DECIMAL(10, 0)) AS VARCHAR(10))) AS DIVISION
FROM 
    TblPagos A;";
    $stmt = $dbh->query($query);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
  
      foreach ($results as $row) {
        echo "<tr>
                <td>{$row['CUSTOMER_ID']}</td>
                <td>{$row['SREAL']}</td>
                <td>{$row['PAG']}</td>
                <td>{$row['DIVISION']}</td>
               </tr>";
    }

    echo "</table>";
} catch (PDOException $e) {
    // Manejar cualquier excepción durante la conexión o consulta
    echo "Error: " . $e->getMessage();
}
?>
