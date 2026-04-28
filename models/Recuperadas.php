<?php
try {
require_once "config/config.php";
require_once "views/partes/js_tables.php";
require_once "models/UserPermisos.php";

    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
if ($p == 1) {
  $query = "SELECT DISTINCT A.CUSTOMER_ID CLI, A.CUENTA CUEN, A.CLIENTE CLIE, cast(A.SALDO as decimal(10,2)) SAL, cast(P.PAGOREAL as decimal (10,2)) DMO, 
  CASE 
      WHEN CAST(P.PAGOREAL AS DECIMAL(10,2)) >= CAST(A.SALDO AS DECIMAL(10,2)) THEN '100%'
      ELSE 
     CONCAT(ROUND(((CAST(P.PAGOREAL AS DECIMAL(10,2)) / CAST(A.SALDO AS DECIMAL(10,2))) *100)), '%')
  END AS PR, 
  CASE 
  WHEN  ROUND(((CAST(P.PAGOREAL AS DECIMAL(10,2)) / CAST(A.SALDO AS DECIMAL(10,2))) *100)) >= 100 THEN 'SI'
  ELSE 'NO'
  END PRU
  FROM asignacionmovil A, TblPagos P
  where A.CUSTOMER_ID = P.CUSTOMER_ID
  AND P.PAGO > 0";
  $stmt = $dbh->query($query);
  $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($results as $row) {
      echo "<tr>
              <td>{$row['CLI']}</td>
              <td>{$row['CUEN']}</td>
              <td>{$row['CLIE']}</td>
              <td>{$row['SAL']}</td>
              <td>{$row['DMO']}</td>
              <td>{$row['PR']}</td>   
              <td>{$row['PRU']}</td>          


            </tr>";
  }

  echo "</table>";

}
else {
  $query = "SELECT DISTINCT A.CUSTOMER_ID CLI, A.CUENTA CUEN, A.CLIENTE CLIE, cast(A.SALDO as decimal(10,2)) SAL, cast(P.PAGOREAL as decimal (10,2)) DMO, 
  CASE 
      WHEN CAST(P.PAGOREAL AS DECIMAL(10,2)) >= CAST(A.SALDO AS DECIMAL(10,2)) THEN '100%'
      ELSE 
     CONCAT(ROUND(((CAST(P.PAGOREAL AS DECIMAL(10,2)) / CAST(A.SALDO AS DECIMAL(10,2))) *100)), '%')
  END AS PR, 
  CASE 
  WHEN  ROUND(((CAST(P.PAGOREAL AS DECIMAL(10,2)) / CAST(A.SALDO AS DECIMAL(10,2))) *100)) >= 100 THEN 'SI'
  ELSE 'NO'
  END PRU
  FROM asignacionmovil A
  INNER JOIN TblPagos P ON A.CUSTOMER_ID = P.CUSTOMER_ID
  INNER JOIN MORAS M ON A.CUSTOMER_ID  = M.CUSTOMER_ID
  WHERE  P.PAGO > 0  
  AND M.CodigoEmpleado = '" . $u . "'";
  $stmt = $dbh->query($query);
  $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($results as $row) {
      echo "<tr>
              <td>{$row['CLI']}</td>
              <td>{$row['CUEN']}</td>
              <td>{$row['CLIE']}</td>
              <td>{$row['SAL']}</td>
              <td>{$row['DMO']}</td>
              <td>{$row['PR']}</td>   
              <td>{$row['PRU']}</td>          


            </tr>";
  }

  echo "</table>";

}


}

     catch (PDOException $e) {
    // Manejar cualquier excepción durante la conexión o consulta
    echo "Error: " . $e->getMessage();
}

?>
