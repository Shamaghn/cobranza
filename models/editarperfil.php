<?php
include_once "config/config.php";
include_once "views/partes/alertas.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $Cod = $_POST['Cempleado'];
    $Nombre = $_POST['nempleado'] ?? '';
    $Mora1 = isset($_POST['mora1']) ? 1 : 0;
    $Mora2 = isset($_POST['mora2']) ? 1 : 0;
    $Mora3 = isset($_POST['mora3']) ? 1 : 0;
    $Mora4 = isset($_POST['mora4']) ? 1 : 0;
    $Mora5 = isset($_POST['mora5']) ? 1 : 0;
    $Inter = isset($_POST['inter']) ? 1 : 0;
    $C93 = isset($_POST['ciclo93']) ? 1 : 0;
    $C94 = isset($_POST['ciclo94']) ? 1 : 0;
    $C46 = isset($_POST['ciclo46']) ? 1 : 0;
    $C48 = isset($_POST['ciclo48']) ? 1 : 0;
    $estado = $_POST['estad'] ?? 0;

    try {
        // Log start time
        $startTime = microtime(true);

        // Establish database connection

        $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Update employee data
        $query = "UPDATE TblGestores 
                  SET NombreCompleto = :columna2, MM1 = :columna3, MM2 = :columna4, MM3 = :columna5, MM4 = :columna12,
                  MM5 = :columna13,  
                      Estado = :columna6, Interna = :columna7, C93 = :columna8, C94 = :columna9, 
                      C46 = :columna10, C48 = :columna11
                  WHERE CodigoEmpleado = :columna1";
        $stmt = $dbh->prepare($query);
        $stmt->bindParam(':columna1', $Cod);
        $stmt->bindParam(':columna2', $Nombre);

        $stmt->bindParam(':columna3', $Mora1);
        $stmt->bindParam(':columna4', $Mora2);
        $stmt->bindParam(':columna5', $Mora3);
        $stmt->bindParam(':columna12', $Mora4);
        $stmt->bindParam(':columna13', $Mora5);


        $stmt->bindParam(':columna6', $estado);
        $stmt->bindParam(':columna7', $Inter);
        $stmt->bindParam(':columna8', $C93);
        $stmt->bindParam(':columna9', $C94);
        $stmt->bindParam(':columna10', $C46);
        $stmt->bindParam(':columna11', $C48);
        $stmt->execute();

        // Log end time and calculate duration
        $endTime = microtime(true);
        $executionTime = $endTime - $startTime;
        error_log("Update query executed in $executionTime seconds");

        // Show SweetAlert after update
        $alerta = "<script>
        Swal.fire({
            title: 'Éxito',
            text: 'Se actualizó correctamente el perfil de gestor del usuario: $Cod | $Nombre.',
            icon: 'success'
        }).then(() => {
            window.location.href = '".$_SERVER['HTTP_REFERER']."';
        });
    </script>";
    
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    } finally {
        $dbh = null; // Close the database connection
    }
} else {
    echo "Acceso no permitido.";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Actualizar Perfil</title>
    
</head>
<body>
    <?php echo $alerta ?? ''; ?>
</body>
</html>
