<?php

require_once "config/config.php";
require_once "views/partes/js_tables.php";
require_once "models/UserPermisos.php";


    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

  
      $query = "WITH MORA_1 AS (
    SELECT 
        CASE
            WHEN P.MORA < 31 THEN 'MORA 1'
            WHEN P.MORA BETWEEN 31 AND 60 THEN 'MORA 2'
            WHEN P.MORA BETWEEN 61 AND 90 THEN 'MORA 3'
            WHEN P.MORA BETWEEN 91 AND 120 THEN 'MORA 4'
            WHEN P.MORA > 120 THEN 'MORA 5+'
            ELSE 'REVISAR DIAS MORA'
        END AS MORAP, 
        P.BILLCYCLE AS CICLO,
        P.CUSTOMER_ID,
        P.SALDO,
        COALESCE(T.PAGOREAL, 0) AS PAGOREAL
    FROM asignacionmovil P
    INNER JOIN MORASM M ON P.CUSTOMER_ID = M.CUSTOMER_ID
    LEFT JOIN TblPagos T ON P.CUSTOMER_ID = T.CUSTOMER_ID
    WHERE M.CodigoEmpleado = '" . $u . "'
)
SELECT 
    MORAP,
    CICLO,
    COUNT(CUSTOMER_ID) AS CANTIDAD,
    CONCAT('$', FORMAT(SUM(SALDO), 2)) AS SALDOTOTAL,
    CONCAT('$', FORMAT(SUM(PAGOREAL), 2)) AS PAGOREAL
FROM MORA_1
GROUP BY MORAP, CICLO;";
      $stmt = $dbh->query($query);
      $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
        foreach ($results as $row) {
          echo "<tr>
                 
                  <td>{$row['CICLO']}</td>
                  <td>{$row['MORAP']}</td>
                  <td>{$row['CANTIDAD']}</td>
                  <td>{$row['SALDOTOTAL']}</td>
                   <td>{$row['PAGOREAL']}</td>
                 
                </tr>";
      }
  
      echo "</table>";
   
?>
