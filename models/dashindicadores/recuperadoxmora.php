<?php
try {
    // Consulta para obtener datos de recuperado por mora
    $query11 = "SELECT 
    CASE 
        WHEN P.DIASMORA BETWEEN 1 AND 30 THEN 'MORA 1'
        WHEN P.DIASMORA BETWEEN 31 AND 90 THEN 'MORA 2-3'
        WHEN P.DIASMORA > 90 THEN 'MORA 4'
        ELSE
        'SIN PAGOS'
    END AS MORA,
    FORMAT(COUNT(M.CUSTOMER_ID),0) AS CANT, 
    CONCAT('$ ', FORMAT(SUM(A.SALDO), 2)) AS SALD, 
    CONCAT('$ ', FORMAT(IFNULL(SUM(P.PAGOREAL), 0), 2)) AS RECUP, 
    IF(SUM(A.SALDO) = 0, '0', CONCAT(FORMAT((IFNULL(SUM(P.PAGOREAL), 0) / SUM(A.SALDO)) * 100, 0), '%')) AS RECC
FROM 
    MORAS M
INNER JOIN 
    Usuarios U ON M.CodigoEmpleado = U.CodEmpleado
INNER JOIN 
    asignacionmovil A ON A.CUSTOMER_ID = M.CUSTOMER_ID
LEFT JOIN 
    TblPagos P ON A.CUSTOMER_ID = P.CUSTOMER_ID
GROUP BY 
    MORA
ORDER BY  
    CANT DESC, 
    SALD DESC";
    $stmt11 = $dbh->query($query11);
    $results11 = $stmt11->fetchAll(PDO::FETCH_ASSOC);

    // Mostrar datos en forma de tabla
    echo "<tbody>";
    foreach ($results11 as $row) {
        echo "<tr>
                <td>{$row['MORA']}</td>
                <td>{$row['CANT']}</td>
                <td>{$row['SALD']}</td>
                <td>{$row['RECUP']}</td>
                <td>{$row['RECC']}</td>
              </tr>";
    }
    echo "</tbody>";

} catch (PDOException $e) {
    // Manejar cualquier excepción durante la conexión o consulta
    echo "Error: " . $e->getMessage();
}
?>
