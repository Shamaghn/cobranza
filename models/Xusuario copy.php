<?php
try {
require_once "config/config.php";
require_once "views/partes/js_tables.php";
require_once "models/UserPermisos.php";

    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
if ($p == 1) {
    $queryss = "WITH AggData AS (
        SELECT  
            M.CodigoEmpleado, 
            A.BILLCYCLE,
            CASE 
                WHEN A.MORA < 31 THEN 'MORA 1'
                WHEN A.MORA < 91 THEN 'MORA 2-3'
                WHEN A.MORA > 90 THEN 'MORA 4+'
                ELSE 'REVISAR'
            END AS MOR,
            SUM(A.SALDO) AS TotalSaldo,
            COUNT(M.CUSTOMER_ID) AS CANT
        FROM 
            MORAS M
        INNER JOIN 
            asignacionmovil A ON M.CUSTOMER_ID = A.CUSTOMER_ID
             WHERE CASE 
                WHEN A.MORA < 31 THEN 'MORA 1'
                WHEN A.MORA < 91 THEN 'MORA 2-3'
                WHEN A.MORA > 90 THEN 'MORA 4+'
                ELSE 'REVISAR'
            END = 'MORA 1'
            AND CodigoEmpleado = '" . $u . "'
        GROUP BY  
            M.CodigoEmpleado, 
            A.BILLCYCLE,
            CASE 
                WHEN A.MORA < 31 THEN 'MORA 1'
                WHEN A.MORA < 91 THEN 'MORA 2-3'
                WHEN A.MORA > 90 THEN 'MORA 4+'
                ELSE 'REVISAR'
            END
    )
    SELECT
        CodigoEmpleado, 
        BILLCYCLE, 
        MOR, 
        CASE 
            WHEN MOR = 'MORA 1' THEN FORMAT((TotalSaldo * 0.90) / 26, 2)
            WHEN MOR = 'MORA 2-3' THEN FORMAT((TotalSaldo * 0.25) / 26, 2)
            WHEN MOR = 'MORA 4+' THEN FORMAT((TotalSaldo * 0.035) / 26, 2)
            ELSE 0
        END AS RECUDIARIA,
        CANT, 
        CONCAT('$',FORMAT(TotalSaldo, 2)) AS SALDOO
    FROM AggData";
    $stmt6 = $dbh->query($queryss);
    $result6 = $stmt6->fetchAll(PDO::FETCH_ASSOC);
} else {
    $queryss = "WITH AggData AS (
        SELECT  
            M.CodigoEmpleado, 
            A.BILLCYCLE,
            CASE 
                WHEN A.MORA < 31 THEN 'MORA 1'
                WHEN A.MORA < 91 THEN 'MORA 2-3'
                WHEN A.MORA > 90 THEN 'MORA 4+'
                ELSE 'REVISAR'
            END AS MOR,
            SUM(A.SALDO) AS TotalSaldo,
            COUNT(M.CUSTOMER_ID) AS CANT
        FROM 
            MORAS M
        INNER JOIN 
            asignacionmovil A ON M.CUSTOMER_ID = A.CUSTOMER_ID
            WHERE CASE 
                WHEN A.MORA < 31 THEN 'MORA 1'
                WHEN A.MORA < 91 THEN 'MORA 2-3'
                WHEN A.MORA > 90 THEN 'MORA 4+'
                ELSE 'REVISAR'
            END = 'MORA 1'
            AND CodigoEmpleado = '" . $u . "'
        GROUP BY  
            M.CodigoEmpleado, 
            A.BILLCYCLE,
            CASE 
                WHEN A.MORA < 31 THEN 'MORA 1'
                WHEN A.MORA < 91 THEN 'MORA 2-3'
                WHEN A.MORA > 90 THEN 'MORA 4+'
                ELSE 'REVISAR'
            END
    )
    SELECT
        CodigoEmpleado, 
        BILLCYCLE, 
        MOR, 
        CASE 
            WHEN MOR = 'MORA 1' THEN FORMAT((TotalSaldo * 0.90) / 26, 2)
            WHEN MOR = 'MORA 2-3' THEN FORMAT((TotalSaldo * 0.25) / 26, 2)
            WHEN MOR = 'MORA 4+' THEN FORMAT((TotalSaldo * 0.035) / 26, 2)
            ELSE 0
        END AS RECUDIARIA,
        CANT, 
        FORMAT(TotalSaldo, 2) AS SALDOO
    FROM AggData";
    $stmt6 = $dbh->query($queryss);
    $result6 = $stmt6->fetchAll(PDO::FETCH_ASSOC);

}
} catch (PDOException $e) {
    // Manejar cualquier excepción durante la conexión o consulta
    echo "Error: " . $e->getMessage();
}








?>