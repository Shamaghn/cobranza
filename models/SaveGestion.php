<?php

include_once "config/config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $Gestion = $_POST["Gestion"];
    $FCompromiso = $_POST["FCompromiso"];
    $customer = $_POST["customer"];
    $nomen = $_POST["nomen"];
    $tcon = $_POST["tcon"];
    $tges = $_POST["tges"];
    $user = $_POST["use"];

    $ContratoO = $_POST["conbase"];
    $Referencia = $_POST["referencia"];

    try {
        // Preparar la llamada al procedimiento almacenado
        $query = "CALL InsertGestion(:customer, :gestion, :fcompromiso, :nomen, :tcon, :tges, :user, :contra, :ref)";

        $stmt = $dbh->prepare($query);

        // Enlazar los parámetros
        $stmt->bindParam(':customer', $customer);
        $stmt->bindParam(':gestion', $Gestion);
        $stmt->bindParam(':fcompromiso', $FCompromiso);
        $stmt->bindParam(':nomen', $nomen);
        $stmt->bindParam(':tcon', $tcon);
        $stmt->bindParam(':tges', $tges);
        $stmt->bindParam(':user', $user);
        $stmt->bindParam(':contra', $ContratoO);
        $stmt->bindParam(':ref', $Referencia);

        // Ejecutar la consulta
        $stmt->execute();

        // Redirigir a la página anterior
        header("Location: $_SERVER[HTTP_REFERER]");
    } catch (PDOException $e) {
        // Manejar errores
        echo "Error: " . $e->getMessage();
    }

    // Cerrar la conexión
    $dbh = null;
} else {
    echo "Acceso no permitido.";
}