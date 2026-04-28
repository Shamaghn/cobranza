

<?php
try {
    require_once "config/config.php";

    $contrato = $_GET['id'];

    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $dbh2->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $query = "SELECT A.contrato, A.cliente,  A.identidad, A.email, A.telefonocontacto, A.departamento, A.municipio, A.direccion, A.nombreref1, A.telefonoref1, A.nombreref2, A.telefonoref2, A.nombreref3, A.telefonoref3, FORMAT(SUM(A.saldo),2) AS SAL, MAX(A.mora) AS MOR
    FROM asignacionfija A
    where contrato = '" . $contrato . "'
    GROUP BY A.contrato, A.cliente,  A.identidad, A.email, A.telefonocontacto, A.departamento, A.municipio, A.direccion, A.nombreref1, A.telefonoref1, A.nombreref2, A.telefonoref2, A.nombreref3, A.telefonoref3";
    $stmt = $dbh->query($query);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $query2 = "SELECT * FROM NomenclaturaContacto";
    $stmt2 = $dbh->query($query2);
    $respuesta = $stmt2->fetchAll(PDO::FETCH_ASSOC);

    $query3 = "SELECT * FROM TipoGestion";
    $stmt3 = $dbh->query($query3);
    $respuesta3 = $stmt3->fetchAll(PDO::FETCH_ASSOC);


    $query5 = "SELECT DISTINCT REPLACE(identidad, '-', '') AS identprueba FROM asignacionfija
    WHERE contrato = $contrato";
    $stmt5 = $dbh->query($query5);
    $results5 = $stmt5->fetchAll(PDO::FETCH_ASSOC);

  
    foreach ($results5 as $row) {
        $cone = $row['identprueba'];

        $query6 = "SELECT DISTINCT * FROM tbl_clientes_fija WHERE REPLACE(identidad, '-', '') = '" . $cone . "'";
        $stmt6 = $dbh2->query($query6);
        $results6 = $stmt6->fetchAll(PDO::FETCH_ASSOC);
    }


    foreach ($results5 as $row) {
        $cone = $row['identprueba'];
        

        $query7 = "SELECT DISTINCT * FROM BaseIHSS WHERE REPLACE(IDENTIDAD, '-', '') = '" . $cone . "'";
        $stmt7 = $dbh->query($query7);
        $results7 = $stmt7->fetchAll(PDO::FETCH_ASSOC);
    }

 

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

$dbh = null;

?>