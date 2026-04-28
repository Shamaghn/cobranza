<?php
$id = $_GET['id'];
try {
    require_once "config/config.php";
    
    // Verificar conexiones
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $dbh2->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Consulta 1 - Datos del cliente
    $query = "SELECT CONCAT(T.primernombre, ' ', T.segundonombre, ' ', T.primerapellido, ' ', T.segundoapellido) AS NOMBRE, T.* FROM tbl_clientes_fija T WHERE identidad = :id";
    $stmt = $dbh2->prepare($query);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Consulta 2 - Comentarios
    $query2 = "SELECT COMENTARIO FROM Actividadintf WHERE TRIM(IDENTIDAD) = TRIM(:id)";
    $stmt2 = $dbh->prepare($query2);
    $stmt2->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt2->execute();
    $respuesta = $stmt2->fetchAll(PDO::FETCH_ASSOC);

    // Consulta 3 - Tipo de Gestión
    $query3 = "SELECT * FROM TipoGestion";
    $stmt3 = $dbh->query($query3);
    $respuesta3 = $stmt3->fetchAll(PDO::FETCH_ASSOC);

    // Consulta 4 - Nomenclatura de Contacto
    $query4 = "SELECT * FROM NomenclaturaContacto";
    $stmt4 = $dbh->query($query4);
    $respuesta4 = $stmt4->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

// No cerrar la conexión hasta haber terminado de usarla
?>
