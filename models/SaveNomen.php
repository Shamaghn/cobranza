
<?php
$perfi = $_POST['perfil'] ?? null;
include_once "../config/config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $descnomen = $_POST["descnomen"];
    
    try {
       
        $valorColumna1 = $descnomen;
    
    

        $query = "INSERT INTO NomenclaturaContacto (DescNomen) VALUES (:columna1)";
        

        $stmt = $dbh->prepare($query);
    
     
        $stmt->bindParam(':columna1', $valorColumna1);

        $stmt->execute();
        
        

        header("Location: $_SERVER[HTTP_REFERER]");
    
    } catch (PDOException $e) {
      
        echo "Error: " . $e->getMessage();
    }
    $dbh = null; 
} else {
 
    echo "Acceso no permitido.";
}

    ?>
