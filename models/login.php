<?php
session_start();


// Definir $alerta como una cadena vacía por defecto
$alerta = '';

// Verificar si el formulario ha sido enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obtener credenciales del formulario
    $nombreUsuario = $_POST['user'];
    $contrasena = $_POST['pass'];

    try {
        include_once "../config/config.php";

        // Consulta para verificar las credenciales
        $query = "SELECT * FROM Usuarios WHERE CodEmpleado = :nombre_usuario AND Passw = :contrasena AND Estado = 1";
        $stmt = $dbh->prepare($query);
        $stmt->bindParam(':nombre_usuario', $nombreUsuario);
        $stmt->bindParam(':contrasena', $contrasena);
        $stmt->execute();

        // Verificar si se encontraron resultados
        if ($stmt->rowCount() > 0) {
            // Obtener el perfil del usuario
            $perfilUsuario = obtenerPerfilUsuario($nombreUsuario); // Función para obtener el perfil del usuario

            // Inicio de sesión exitoso
            $_SESSION['CodEmpleado'] = $nombreUsuario;

            // Verificar el perfil del usuario
            if ($perfilUsuario === 1) {
                header("Location: ../inicio");
                exit();
            } else {
                header("Location: ../M1");
                exit();
            }
        } else {
            // Establecer el mensaje de alerta
            $alerta = "<script>Swal.fire({
                title: 'ERROR!',
                text: 'Credenciales incorrectas | intentelo de nuevo.',
                icon: 'error'}).then(() => {
                    window.location.href = '$_SERVER[HTTP_REFERER]';
              });</script>";
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }

    $dbh = null; // Cerrar la conexión
}

// Función para obtener el perfil del usuario
function obtenerPerfilUsuario($perfilUsuario) {
    // Aquí debes implementar la lógica para obtener el perfil del usuario
    // Puedes realizar una consulta a la base de datos o utilizar otro método
    // Devuelve el perfil del usuario
    return $perfilUsuario;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title></title>
    <!-- Agregar enlaces para SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <!-- Mostrar la alerta aquí -->
    <?php echo $alerta; ?>

</body>
</html>


