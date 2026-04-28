<?php  
include_once "config/config.php";
include_once "views/partes/alertas.php";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $customer = $_POST['customer'];
    $empleado = $_POST['use'];
    $actividad = $_POST['actividad'];
    
    try{

                // Verificar si el código de empleado ya existe en la base de datos
                $query = "SELECT COUNT(*) AS total FROM Actividad WHERE CUSTOMER = :codigo";
                $stmt = $dbh->prepare($query);
                $stmt->bindParam(':codigo', $customer);
                $stmt->execute();
                $result = $stmt->fetch(PDO::FETCH_ASSOC);


                if ($result['total'] > 0) {

                     // Actualizar los datos del empleado
        $query = "UPDATE Actividad 
        SET CUSTOMER = :columna1, USUARIO = :columna2, COMENTARIO = :columna3
        WHERE CUSTOMER = :columna1";
$stmt = $dbh->prepare($query);
$stmt->bindParam(':columna1', $customer);
$stmt->bindParam(':columna2', $empleado);
$stmt->bindParam(':columna3', $actividad);
$stmt->execute();

// Mostrar SweetAlert después de la actualización
$alerta = "<script>Swal.fire({
  title: 'Éxito',
  text: ' Actualizado correctamente',
  icon: 'success'
}).then(() => {
  window.location.href = '$_SERVER[HTTP_REFERER]';
});</script>";
                }

            else {

                $query = "INSERT INTO Actividad (CUSTOMER, USUARIO, COMENTARIO ) VALUES (:columna1, :columna2, :columna3)";
        
                $stmt = $dbh->prepare($query);
             
                $stmt->bindParam(':columna1', $customer);
                $stmt->bindParam(':columna2', $empleado);
                $stmt->bindParam(':columna3', $actividad);
                $stmt->execute();
                
                $alerta = "<script>Swal.fire({
                    title: 'Éxito',
                    text: ' Registro agregado correctamente',
                    icon: 'success'
                  }).then(() => {
                    window.location.href = '$_SERVER[HTTP_REFERER]';
                  });</script>";

            }

            



    }

    catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
        }
        $dbh = null; 
    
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
