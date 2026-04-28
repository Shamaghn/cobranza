<?php
include_once "config/config.php";
include_once 'views/partes/alertas.php';

$alerta = '';  

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST["customer"];
    $ref1 = $_POST["ref1"];
    $tel1 = $_POST["tel1"];
    $ref2 = $_POST["ref2"];
    $tel2 = $_POST["tel2"];
    $ref3 = $_POST["ref3"];
    $tel3 = $_POST["tel3"];
    
    try {
        $query = "CALL EditarReferencia_almacenado(:id, :ref1, :tel1, :ref2, :tel2, :ref3, :tel3)";
        
        $stmt = $dbh->prepare($query);

        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':ref1', $ref1);
        $stmt->bindParam(':tel1', $tel1);
        $stmt->bindParam(':ref2', $ref2);
        $stmt->bindParam(':tel2', $tel2);
        $stmt->bindParam(':ref3', $ref3);
        $stmt->bindParam(':tel3', $tel3);
        
        $stmt->execute();

        // Crear la alerta con SweetAlert y redirigir usando JavaScript
        $alerta = "<script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    title: 'Cambio Exitoso',
                    text: 'Referencias actualizadas correctamente',
                    icon: 'success'
                }).then(() => {
                    window.location.href = '$_SERVER[HTTP_REFERER]';
                });
            });
        </script>";
    
    } catch (PDOException $e) {
        // Mostrar el error usando una alerta y redirigir a la página anterior
        $alerta = "<script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    title: 'Error',
                    text: 'Error al ejecutar la consulta: " . $e->getMessage() . "',
                    icon: 'error'
                }).then(() => {
                    window.location.href = '$_SERVER[HTTP_REFERER]';
                });
            });
        </script>";
    } finally {
        $dbh = null; // Cierra la conexión de manera segura
    }
} else {
    echo "Acceso no permitido.";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title></title>
</head>
<body>
    <?php echo $alerta; ?>
</body>
</html>
