<?php
try {
    require_once "config/config.php";
    require_once "views/partes/js_tables.php";

    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $query = "CALL MontoAsignadoRecuperado(93);";
    $stmt = $dbh->query($query);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($results as $row) {
        echo "<tr>
               
                <td>{$row['NombreCompleto']}</td>
                <td>{$row['MORA1']}</td>
                <td>{$row['MORA2']}</td> 
                <td>{$row['MORA3']}</td>
                <td>{$row['MORA4']}</td>
                <td>{$row['MORA5']}</td>

                  <td>{$row['RECM1']}</td>
                <td>{$row['RECM2']}</td> 
                <td>{$row['RECM3']}</td>
                <td>{$row['RECM4']}</td>
                <td>{$row['RECM5']}</td>
                
                
              </tr>";
    }

    echo "</table>";
} catch (PDOException $e) {
    // Manejar cualquier excepción durante la conexión o consulta
    echo "Error: " . $e->getMessage();
}
?>