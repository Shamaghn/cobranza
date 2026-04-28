
<?php
$perfi = $_POST['perfil'] ?? null;
include_once "../config/config.php";


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $CodigoEmpleado = $_POST["Cempleado"];
    $NombreEmpleado = $_POST["nempleado"];
    $perfil = $_POST["perfil"];
    $Estado = $_POST["estad"];
    $contrasena =  $_POST["Cempleado"];
    $hashContrasena = password_hash($contrasena, PASSWORD_DEFAULT);


    try {
       
        $valorColumna1 = $CodigoEmpleado;
        $valorColumna2 = $NombreEmpleado;
        $valorColumna3 = $perfil;
        $valorColumna4 = $Estado;
        $valorColumna5 = $contrasena . "%2024";
    

        $query = "INSERT INTO Usuarios (CodEmpleado, NombreCompleto, Perfil,Estado, Passw ) VALUES (:columna1, :columna2, :columna3, :columna4, :columna5)";
        

        $stmt = $dbh->prepare($query);
    
     
        $stmt->bindParam(':columna1', $valorColumna1);
        $stmt->bindParam(':columna2', $valorColumna2);
        $stmt->bindParam(':columna3', $valorColumna3);
        $stmt->bindParam(':columna4', $valorColumna4);
        $stmt->bindParam(':columna5', $valorColumna5);
    
        $stmt->execute();
        
   
     echo " <script>       Swal.fire({
                title: 'ERROR!',
                text: 'Validar campo código de empleado.',
                icon: 'success'
              });</script>";

        
        

        header("Location: $_SERVER[HTTP_REFERER]");
    
    } catch (PDOException $e) {
      
        echo "Error: " . $e->getMessage();
    }
    $dbh = null; 
} else {
 
    echo "Acceso no permitido.";
}

    ?>
