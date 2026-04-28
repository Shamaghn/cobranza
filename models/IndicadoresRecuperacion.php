<?php
try {


    $dbh2->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    
    $query2 = "SELECT * FROM NomenclaturaContacto";
    $stmt2 = $dbh2->query($query2);
    $respuesta = $stmt2->fetchAll(PDO::FETCH_ASSOC);

    $query3 = "SELECT * FROM TipoGestion";
    $stmt3 = $dbh2->query($query3);
    $respuesta3 = $stmt3->fetchAll(PDO::FETCH_ASSOC);
 

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

$dbh = null;

?>