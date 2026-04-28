<?php
include_once "config/config.php";

if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['id'])) {
    $CodigoEmpleado = $_GET['id'];

    try {
        $query = "DELETE FROM Usuarios WHERE CodEmpleado = :codigo";
        $stmt = $dbh->prepare($query);
        $stmt->bindParam(':codigo', $CodigoEmpleado);

        if ($stmt->execute()) {
            echo "<script>
                Swal.fire({
                    title: 'Éxito',
                    text: 'Usuario eliminado correctamente.',
                    icon: 'success'
                }).then(() => {
                    window.location.href = '".$_SERVER['HTTP_REFERER']."';
                });
            </script>";
        } else {
            echo "<script>
                Swal.fire({
                    title: 'Error',
                    text: 'No se pudo eliminar el usuario.',
                    icon: 'error'
                }).then(() => {
                    window.location.href = '".$_SERVER['HTTP_REFERER']."';
                });
            </script>";
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
    $dbh = null;
} else {
    echo "Acceso no permitido.";
}
?>
