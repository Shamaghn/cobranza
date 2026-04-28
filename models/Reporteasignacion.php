<?php
try {


    $query13 = "CALL ResumenAsignacion";
    $stmt13 = $dbh->query($query13);
    $results13 = $stmt13->fetchAll(PDO::FETCH_ASSOC);

    foreach ($results13 as $row) {
        echo "<tr>
                <td>{$row['NC']}</td>
                <td>{$row['CUS']}</td>
                <td>{$row['MORA']}</td>
                <td>{$row['SREAL']}</td>

                <td>{$row['PREAL']}</td>
                <td>{$row['CUMPLIMIENTO']}</td>
                <td>{$row['NCREAL']}</td>

                
              </tr>";
    }

    echo "</table>";

} catch (PDOException $e) {
    // Manejar cualquier excepción durante la conexión o consulta
    echo "Error: " . $e->getMessage();
}
?>