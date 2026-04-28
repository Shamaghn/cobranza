<?php
try {
require_once "config/config.php";
require_once "views/partes/js_tables.php";


    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $query = "SELECT contrato, cliente, tecnologia, FORMAT(SUM(saldo),2) SAL, MAX(mora) MOR
    FROM carterainternafija
    GROUP BY contrato, cliente, tecnologia";
    $stmt = $dbh->query($query);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
  
      foreach ($results as $row) {
        echo "<tr>
                <td>{$row['contrato']}</td>
                <td>{$row['cliente']}</td>
                <td>{$row['tecnologia']}</td>
                <td>{$row['SAL']}</td>
                <td>{$row['MOR']}</td>
               </tr>";
    }

    echo "</table>";
} catch (PDOException $e) {
    // Manejar cualquier excepción durante la conexión o consulta
    echo "Error: " . $e->getMessage();
}
?>
