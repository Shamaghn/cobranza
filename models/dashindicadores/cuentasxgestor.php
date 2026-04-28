<?php
try {
    // Incluir archivos necesarios
    require_once "views/partes/js_tables.php";

    // Consulta para obtener datos de recuperado por gestor
    $query4 = "SELECT 
    A.BILLCYCLE CICLO,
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
    A.BILLCYCLE
ORDER BY  
    CANT DESC, 
    SALD DESC;";
    $stmt4 = $dbh->query($query4);
    $results4 = $stmt4->fetchAll(PDO::FETCH_ASSOC);

    // Mostrar datos en forma de tabla
    echo "<tbody>";
    foreach ($results4 as $row) {
        echo "<tr>
                <td>{$row['CICLO']}</td>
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
