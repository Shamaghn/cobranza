

<?php

include_once "config/config.php";
include_once "views/partes/alertas.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $Cod = $_POST['Cempleado'] ?? 0;
    $Nombre = $_POST['nempleado'] ?? 0; 
    $Mora1 = $_POST['mora1'] ?? 0;
    $Mora2 = $_POST['mora2'] ?? 0;
    $Mora4 = $_POST['mora4'] ?? 0;
    $Inter = $_POST['inter'] ?? 0;
    $Status = $_POST['estado'] ?? 1; 
    $C93 = $_POST['ciclo93'] ?? 0; 
    $C94 = $_POST['ciclo94'] ?? 1; 
    $C46 = $_POST['ciclo46'] ?? 1; 
    $C48 = $_POST['ciclo48'] ?? 1; 
    
    try {
        // Verificar si el código de empleado ya existe en la base de datos
        $query = "SELECT COUNT(*) AS total FROM TblGestores WHERE CodigoEmpleado = :codigo";
        $stmt = $dbh->prepare($query);
        $stmt->bindParam(':codigo', $Cod);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Si el código de empleado ya existe, muestra un mensaje de error
        if ($result['total'] > 0) {
            $alerta = "<script>Swal.fire({
                title: 'ERROR!',
                text: 'El código de empleado ya existe en la base de datos.',
                icon: 'error'}).then(() => {
                    window.location.href = '$_SERVER[HTTP_REFERER]';
                });</script>";
                
            
        } else {
            // Si el código de empleado no existe, procede con la inserción
            $query = "INSERT INTO TblGestores (NombreCompleto, CodigoEmpleado, Mora1, Mora2_3, Mora4, Estado, Interna, C93, C94, C46, C48) 
            VALUES (:columna2, :columna1, :columna3, :columna4, :columna5, :columna6, :columna7, :columna8, :columna9, :columna10, :columna11)";
            $stmt = $dbh->prepare($query);
            $stmt->bindParam(':columna1', $Cod);
            $stmt->bindParam(':columna2', $Nombre);
            $stmt->bindParam(':columna3', $Mora1);
            $stmt->bindParam(':columna4', $Mora2);
            $stmt->bindParam(':columna5', $Mora4);
            $stmt->bindParam(':columna6', $Status);
            $stmt->bindParam(':columna7', $Inter);
            $stmt->bindParam(':columna8', $C93);
            $stmt->bindParam(':columna9', $C94);
            $stmt->bindParam(':columna10', $C46);
            $stmt->bindParam(':columna11', $C48);
            $stmt->execute();

// Mostrar SweetAlert después de la inserción
$alerta = "<script>Swal.fire({
    title: 'Éxito',
    text: 'Se agrego correctamente el perfil de gestor al usuario: $Cod | $Nombre.',
    icon: 'success'
}).then(() => {
    window.location.href = '$_SERVER[HTTP_REFERER]';
});</script>";
}
    
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
    $dbh = null; 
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
    <?php echo $alerta ?? ''; ?>

</body>
</html>
