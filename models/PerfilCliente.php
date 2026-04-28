<?php
try {
    require_once "config/config.php";

    $customer = $_GET['id'];

    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $query = "SELECT A.*, P.PAGOREAL AS PR FROM asignacionmovil A LEFT JOIN TblPagos P ON A.CUSTOMER_ID = P.CUSTOMER_ID WHERE A.CUSTOMER_ID = $customer";
    $stmt = $dbh->query($query);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $query2 = "SELECT * FROM NomenclaturaContacto";
    $stmt2 = $dbh->query($query2);
    $respuesta = $stmt2->fetchAll(PDO::FETCH_ASSOC);

    $query3 = "SELECT * FROM TipoGestion";
    $stmt3 = $dbh->query($query3);
    $respuesta3 = $stmt3->fetchAll(PDO::FETCH_ASSOC);

    $query4 = "SELECT CUSTOMER_ID CUS , NOMBRE_REF_1, TELEF_REF_1, NOMBRE_REF_2, TELEF_REF_2, NOMBRE_REF_3, TELEF_REF_3  FROM asignacionmovil WHERE CUSTOMER_ID = $customer";
    $stmt4 = $dbh->query($query4);
    $results4 = $stmt4->fetchAll(PDO::FETCH_ASSOC);


    $query10 = "SELECT  * FROM Actividad WHERE CUSTOMER = $customer ";
    $stmt10 = $dbh->query($query10);
    $respuesta10 = $stmt10->fetchAll(PDO::FETCH_ASSOC);


    $query12 = "SELECT  * FROM CodigoAccion ";
    $stmt12 = $dbh->query($query12);
    $respuesta12 = $stmt12->fetchAll(PDO::FETCH_ASSOC);


    $query13 = "SELECT  * FROM RazonMora ";
    $stmt13 = $dbh->query($query13);
    $respuesta13 = $stmt13->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

$dbh = null;
