<?php

include_once "../config/config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Recibir datos del formulario
    $Gestion = $_POST["Gestion"] ?? null;
    $FCompromiso = $_POST["FCompromiso"] ?? null;
    $identidad = $_POST["identidad"] ?? null;
    $nomen = $_POST["nomen"] ?? null;
    $tcon = $_POST["tcon"] ?? null;
    $tges = $_POST["tges"] ?? null;
    $user = $_POST["use"] ?? null;

    // Verificar si todos los datos necesarios están presentes
    if ($Gestion && $FCompromiso && $identidad && $nomen && $tcon && $tges && $user) {
        try {
            // Preparar la consulta
            $query = "INSERT INTO gestionesintf (identidad, desgestion, fechacompromiso, nomenclatura, tipocontacto, tipoGestion, userGestion) 
                      VALUES (:identidad, :desgestion, :fechacompromiso, :nomenclatura, :tipocontacto, :tipoGestion, :userGestion)";

            // Preparar el statement
            $stmt = $dbh->prepare($query);

            // Vincular los valores
            $stmt->bindParam(':identidad', $identidad);
            $stmt->bindParam(':desgestion', $Gestion);
            $stmt->bindParam(':fechacompromiso', $FCompromiso);
            $stmt->bindParam(':nomenclatura', $nomen);
            $stmt->bindParam(':tipocontacto', $tcon);
            $stmt->bindParam(':tipoGestion', $tges);
            $stmt->bindParam(':userGestion', $user);

            // Ejecutar la consulta
            $stmt->execute();

            // Redirigir al usuario a la página anterior
            header("Location: " . $_SERVER['HTTP_REFERER']);
            exit();

        } catch (PDOException $e) {
            // Mostrar el mensaje de error en caso de fallo
            echo "Error: " . $e->getMessage();
        }
    } else {
        echo "Todos los campos son obligatorios.";
    }

    // Cerrar la conexión a la base de datos
    $dbh = null;

} else {
    echo "Acceso no permitido.";
}
?>
