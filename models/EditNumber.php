<?php
include_once "config/config.php";
include_once 'views/partes/alertas.php';

$alerta = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST["customer"];
    $num1 = $_POST["num1"];
    $num2 = $_POST["num2"];

    try {
        $query = "CALL EditarNumerosNuevos_almacenado(:id, :num1, :num2)";

        $stmt = $dbh->prepare($query);

        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':num1', $num1);
        $stmt->bindParam(':num2', $num2);

        $stmt->execute();

        // Crear la alerta con SweetAlert y redirigir usando JavaScript
        $alerta = "<script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    title: 'Cambio Exitoso',
                    text: 'Números actualizados correctamente',
                    icon: 'success'
                }).then(() => {
                    window.location.href = '" . $_SERVER['HTTP_REFERER'] . "';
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
                    window.location.href = '" . $_SERVER['HTTP_REFERER'] . "';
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
    <!-- Incluye los scripts de SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
</head>

<body>
    <?php echo $alerta; ?>
</body>

</html>