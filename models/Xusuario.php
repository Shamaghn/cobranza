<?php

require_once "config/config.php";
require_once "views/partes/js_tables.php";
require_once "models/UserPermisos.php";

    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $queryss = "WITH MORA_1 AS (
    SELECT 
        P.CUSTOMER_ID AS CUSTO,
        P.SALDO AS SALD
    FROM asignacionmovil P
    INNER JOIN MORASM M ON P.CUSTOMER_ID = M.CUSTOMER_ID
    WHERE M.CodigoEmpleado = '" . $u . "'
)
SELECT 
FORMAT(COUNT(CUSTO), 0) AS CANTIDAD,
    CONCAT('$', FORMAT(SUM(SALD), 2)) AS SALDOTOTAL
FROM MORA_1;";
    $stmt6 = $dbh->query($queryss);
    $result6 = $stmt6->fetchAll(PDO::FETCH_ASSOC);




    $queryss2 = "SELECT FORMAT(COUNT(M.CUSTOMER_ID), 0) AS CANTIDAD2,  CONCAT('$', FORMAT(SUM(P.PAGOREAL), 2)) AS PAGO 
    FROM MORASM M
INNER JOIN TblPagos P ON M.CUSTOMER_ID = P.CUSTOMER_ID
WHERE M.CodigoEmpleado = '" . $u . "';";
        $stmt62 = $dbh->query($queryss2);
        $result62 = $stmt62->fetchAll(PDO::FETCH_ASSOC);









?>