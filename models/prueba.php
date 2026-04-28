<?php
// Verificar si se recibieron los datos correctamente
if(isset($_POST['codigo_empleado'], $_POST['nombre'], $_POST['perfil'], $_POST['estado'])) {
    // Capturar los datos enviados por AJAX
    $codigoempleado = $_POST['codigo_empleado'];
    $nombre = $_POST['nombre'];
    $perfil = $_POST['perfil'];
    $estado = $_POST['estado'];
}
