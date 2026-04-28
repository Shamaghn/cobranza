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
)
SELECT 
FORMAT(COUNT(CUSTO), 0) AS CANTIDAD, 
    CONCAT('$', FORMAT(SUM(SALD), 2)) AS SALDOTOTAL
FROM MORA_1;";
    $stmt6 = $dbh->query($queryss);
    $result6 = $stmt6->fetchAll(PDO::FETCH_ASSOC);




    $queryss2 = "SELECT FORMAT(COUNT(M.CUSTOMER_ID), 0) AS CANTIDAD2,  CONCAT('$', FORMAT(SUM(P.PAGOREAL), 2)) AS PAGO 
    FROM MORASM M
INNER JOIN TblPagos P ON M.CUSTOMER_ID = P.CUSTOMER_ID";
        $stmt62 = $dbh->query($queryss2);
        $result62 = $stmt62->fetchAll(PDO::FETCH_ASSOC);




        $c93 = "WITH c93 AS (
            SELECT 
                P.CUSTOMER_ID AS CUSTO,
                P.SALDO AS SALD
            FROM asignacionmovil P
            INNER JOIN MORASM M ON P.CUSTOMER_ID = M.CUSTOMER_ID
    WHERE P.BILLCYCLE = 93
        )
        SELECT 
        FORMAT(COUNT(CUSTO), 0) AS CANTIDAD, 
            CONCAT('$', FORMAT(SUM(SALD), 2)) AS SALDOTOTAL
        FROM c93;";
            $stmt99 = $dbh->query($c93);
            $result99 = $stmt99->fetchAll(PDO::FETCH_ASSOC);




            $Rc93 = "SELECT FORMAT(COUNT(M.CUSTOMER_ID), 0) AS CANTIDAD93,  CONCAT('$', FORMAT(SUM(P.PAGOREAL), 2)) AS PAGO93 
    FROM MORASM M
    INNER JOIN asignacionmovil A ON M.CUSTOMER_ID = A.CUSTOMER_ID
INNER JOIN TblPagos P ON M.CUSTOMER_ID = P.CUSTOMER_ID
WHERE A.BILLCYCLE = 93";
                $stmtc93 = $dbh->query($Rc93);
                $resultc93 = $stmtc93->fetchAll(PDO::FETCH_ASSOC);

                
        



                $c94 = "WITH c93 AS (
                    SELECT 
                        P.CUSTOMER_ID AS CUSTO,
                        P.SALDO AS SALD
                    FROM asignacionmovil P
                    INNER JOIN MORASM M ON P.CUSTOMER_ID = M.CUSTOMER_ID
            WHERE P.BILLCYCLE = 94
                )
                SELECT 
                FORMAT(COUNT(CUSTO), 0) AS CANTIDAD, 
                    CONCAT('$', FORMAT(SUM(SALD), 2)) AS SALDOTOTAL
                FROM c93;";
                    $stmt94 = $dbh->query($c94);
                    $resul94 = $stmt94->fetchAll(PDO::FETCH_ASSOC);



                    $Rc94 = "SELECT FORMAT(COUNT(M.CUSTOMER_ID), 0) AS CANTIDAD94,  CONCAT('$', FORMAT(SUM(P.PAGOREAL), 2)) AS PAGO94 
                    FROM MORASM M
                    INNER JOIN asignacionmovil A ON M.CUSTOMER_ID = A.CUSTOMER_ID
                INNER JOIN TblPagos P ON M.CUSTOMER_ID = P.CUSTOMER_ID
                WHERE A.BILLCYCLE = 94";
                                $stmtc94 = $dbh->query($Rc94);
                                $resultc94 = $stmtc94->fetchAll(PDO::FETCH_ASSOC);


?>