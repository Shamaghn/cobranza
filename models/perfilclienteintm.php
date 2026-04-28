
<?php
$id = $_GET['id'];
try {
    require_once "config/config.php";

    

    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $dbh2->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $query = "SELECT CONCAT(T.primernombre, ' ' , T.segundonombre, ' ' , T.primerapellido, ' ', T.segundoapellido) AS NOMBRE, T.*  FROM tbl_clientes_movil T  WHERE identidad = '" . $id. "'";
    $stmt = $dbh2->query($query);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $query2 = "SELECT COMENTARIO FROM Actividadintm WHERE TRIM(IDENTIDAD) = TRIM(:id)";
    $stmt2 = $dbh->prepare($query2);
    $stmt2->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt2->execute();
    $respuesta = $stmt2->fetchAll(PDO::FETCH_ASSOC);

    $query3 = "SELECT * FROM TipoGestion";
    $stmt3 = $dbh->query($query3);
    $respuesta3 = $stmt3->fetchAll(PDO::FETCH_ASSOC);

    $query4 = "SELECT * FROM NomenclaturaContacto";
    $stmt4 = $dbh->query($query4);
    $respuesta4 = $stmt4->fetchAll(PDO::FETCH_ASSOC);

    
  


} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

$dbh = null;

?>