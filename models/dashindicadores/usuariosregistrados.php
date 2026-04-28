<?php
try {
    // Consulta para obtener datos de usuarios
    $query13 = "SELECT 
    M.CodigoEmpleado AS CODEMPL, 
    U.NombreCompleto AS NOMB, 
    COUNT(M.CUSTOMER_ID) AS CANT, 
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
    M.CodigoEmpleado, U.NombreCompleto
ORDER BY  
    CANT DESC, 
    SALD DESC;";
    $stmt13 = $dbh->query($query13);
    $results13 = $stmt13->fetchAll(PDO::FETCH_ASSOC);

    // Mostrar datos en forma de tabla
    echo "<tbody>";
    foreach ($results13 as $row) {
        echo "<tr>
                <td>{$row['CODEMPL']}</td>
                <td>{$row['NOMB']}</td>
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
