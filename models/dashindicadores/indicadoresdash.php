<?php
require_once "config/config.php";

try {
    // Establecer el modo de error de PDO
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Consulta para obtener el total de cuentas asignadas y saldo asignado
    $query = "SELECT FORMAT(COUNT(A.CUSTOMER_ID), 0) AS CANTIDAD, CONCAT('$', ' ', FORMAT(SUM(A.SALDO), 2)) AS SALDOASIGNADO
              FROM asignacionmovil A";
    $stmt = $dbh->query($query);
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Consulta para obtener el total de cuentas recuperadas y monto recuperado
    $query2 = "SELECT DISTINCT 
    CASE WHEN CONCAT('$', ' ', FORMAT(SUM(P.PAGOREAL), 2)) IS NULL THEN 0
    ELSE
    CONCAT('$', ' ', FORMAT(SUM(P.PAGOREAL), 2))
    END
    AS RECU, 
        CASE WHEN FORMAT(COUNT(A.CUSTOMER_ID),0) IS NULL THEN 0
        ELSE
        FORMAT(COUNT(A.CUSTOMER_ID),0) 
        END
         AS CANTIDADR
                   FROM asignacionmovil A
                   JOIN TblPagos P ON A.CUSTOMER_ID = P.CUSTOMER_ID
                   WHERE P.PAGO > 0";
    $stmt2 = $dbh->query($query2);
    $result2 = $stmt2->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    // Manejo de excepciones
    echo "Error: " . $e->getMessage();
}
?>
