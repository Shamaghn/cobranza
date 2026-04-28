<?php
include_once "config/config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $tgestion = $_POST["tgestion"];
    
    try {
        // Begin transaction
        $dbh->beginTransaction();

        $query = "CALL InsertTipoGestion(:tgestion)";
        
        $stmt = $dbh->prepare($query);
        $stmt->bindParam(':tgestion', $tgestion);

        if ($stmt->execute()) {
            // Commit transaction
            $dbh->commit();
            echo "Inserción exitosa";
            // header("Location: $_SERVER[HTTP_REFERER]");
        } else {
            // Rollback transaction
            $dbh->rollBack();
            echo "Fallo en la inserción";
        }
        
    } catch (PDOException $e) {
        // Rollback transaction in case of error
        $dbh->rollBack();
        echo "Error: " . $e->getMessage();
    }
    $dbh = null; 
} else {
    echo "Acceso no permitido.";
}
?>
