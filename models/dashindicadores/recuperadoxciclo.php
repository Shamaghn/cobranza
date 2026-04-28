<?php
try {
    // Consulta para obtener datos de recuperado por ciclo de factura
    $query12 = "SELECT DISTINCT A.BILLCYCLE CICLO, CONCAT('$',' ',FORMAT(SUM(P.PAGOREAL), 2)) RECU, COUNT(A.CUSTOMER_ID) CANTIDADR
                FROM asignacionmovil A, TblPagos P, MORAS M
                WHERE A.CUSTOMER_ID = P.CUSTOMER_ID
                AND A.CUSTOMER_ID = M.CUSTOMER_ID
                AND P.PAGO > 0";
    $stmt12 = $dbh->query($query12);
    $results12 = $stmt12->fetchAll(PDO::FETCH_ASSOC);

    // Mostrar datos en forma de tabla
    echo "<tbody>";
    foreach ($results12 as $row) {
        echo "<tr>
                <td>{$row['CICLO']}</td>
                <td>{$row['CANTIDADR']}</td>
                <td>{$row['RECU']}</td>
              </tr>";
    }
    echo "</tbody>";

} catch (PDOException $e) {
    // Manejar cualquier excepción durante la conexión o consulta
    echo "Error: " . $e->getMessage();
}
?>
