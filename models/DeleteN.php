<?php
include_once "config/config.php";

if (isset($_GET['id'])) {
    // Obtener el ID del parámetro de consulta
    $id = $_GET['id'];
    
    try {
        // Preparar la consulta DELETE
        $query = "DELETE FROM NomenclaturaContacto WHERE CodigoNomen  = :id";
        
        $stmt = $dbh->prepare($query);
        
        // Vincular el valor del parámetro
        $stmt->bindParam(':id', $id);
        
        // Ejecutar la declaración
        $stmt->execute();
        
        // Redirigir de vuelta a la página anterior
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit;
    } catch (PDOException $e) {
        // Mostrar el error
        echo "Error: " . $e->getMessage();
    }
    
    // Cerrar la conexión
    $dbh = null; 
} else {
    echo "No se especificó el ID.";
}
?>
