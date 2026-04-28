<?php
include_once 'config/config.php';
include_once 'views/partes/alertas.php';

// Configurar las opciones de PDO
$dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    // Crear una instancia de PDO
    $pdo = new PDO($dsn, $user, $pass, $options);

    // Nombre de la tabla a borrar
    $table = 'asignacionmovil';

    // Consulta SQL para borrar la tabla
    $sql = "DELETE FROM $table
    WHERE BILLCYCLE = 93 ";

    // Preparar y ejecutar la consulta
    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    // SweetAlert mensaje de éxito

    $alerta = "<script>Swal.fire({
        title: 'Éxito',
        text: 'Se elimino los registros con ciclo 93',
        icon: 'success'
    }).then(() => {
        window.location.href = '$_SERVER[HTTP_REFERER]';
    });</script>";

} catch (PDOException $e) {
    // SweetAlert mensaje de error

    $alerta = "<script>Swal.fire({
        title: 'ERROR',
        text: 'Se produjo un error al intentar borrar la base de datos',
        icon: 'ERROR'
    }).then(() => {
        window.location.href = '$_SERVER[HTTP_REFERER]';
    });</script>";

}
?>

<!DOCTYPE html>
<html>
<head>
    <title></title>
</head>
<body>
    <?php echo $alerta ?? ''; ?>
</body>
</html>