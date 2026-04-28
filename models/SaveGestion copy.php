
<?php

include_once "../config/config.php";
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $Gestion = $_POST["Gestion"];
    $FCompromiso = $_POST["FCompromiso"];
    $customer = $_POST["customer"];

    $nomen = $_POST["nomen"];
    $tcon = $_POST["tcon"];
    $tges = $_POST["tges"];
    $user = $_POST["use"];

  


    
    try {
       
        $valorColumna1 = $customer;
        $valorColumna2 = $Gestion;

        $valorColumna3 = $FCompromiso;
        $valorColumna4 = $nomen;
        $valorColumna5 = $tcon;
        $valorColumna6 = $tges;
        $valorColumna7 = $user;
        
    

        $query = "INSERT INTO Gestiones (Customer, DesGestion,FechaCompromiso, Nomenclatura, TipoContacto, TipoGestion, UserGestion) VALUES (:columna1, :columna2, :columna3, :columna4, :columna5, :columna6, :columna7)";
        

        $stmt = $dbh->prepare($query);
    
     
        $stmt->bindParam(':columna1',$valorColumna1);
        $stmt->bindParam(':columna2', $valorColumna2);
        $stmt->bindParam(':columna3', $valorColumna3);
        $stmt->bindParam(':columna4', $valorColumna4);
        $stmt->bindParam(':columna5', $valorColumna5);
        $stmt->bindParam(':columna6', $valorColumna6);
        $stmt->bindParam(':columna7', $valorColumna7);
    
    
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






