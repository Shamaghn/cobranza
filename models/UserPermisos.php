<?php


try {
require_once "config/config.php";



$cod =  $_SESSION['CodEmpleado'];
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $co =  $_SESSION['CodEmpleado'];

    $query = "SELECT A.CodEmpleado CC, A.Perfil FF, A.NombreCompleto N
    FROM Usuarios A
    WHERE CodEmpleado = '" . $co . "'";
    $stmt = $dbh->query($query);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    if (count($results) > 0) {
        foreach ($results as $row) {
$u =  $row['CC'];
$p =  $row['FF'];       
$n =  $row['N'];   


        }
        
      } 
 
} catch (PDOException $e) {
    // Manejar cualquier excepción durante la conexión o consulta
    echo "Error: " . $e->getMessage();
}

                  
              

