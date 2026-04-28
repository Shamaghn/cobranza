<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $Mora = $_POST["Mora"];
    $Ciclo = $_POST["nomen"];

try { 
    require_once "config/config.php";
if ($Mora == 1 && $Ciclo == 93 ) {
   require_once "models/asignacion/m1c93.php";
    
    header("Location: $_SERVER[HTTP_REFERER]");
}elseif ($Mora == 2 && $Ciclo == 93 ) {
    require_once "models/asignacion/m2c93.php";
     
     header("Location: $_SERVER[HTTP_REFERER]");
 } elseif ($Mora == 3 && $Ciclo == 93 ) {
    require_once "models/asignacion/m3c93.php";
     
     header("Location: $_SERVER[HTTP_REFERER]");
 }
 elseif ($Mora == 4 && $Ciclo == 93 ) {
    require_once "models/asignacion/m4c93.php";
     
     header("Location: $_SERVER[HTTP_REFERER]");
 }
 elseif ($Mora == 5 && $Ciclo == 93 ) {
    require_once "models/asignacion/m5c93.php";
     
     header("Location: $_SERVER[HTTP_REFERER]");
 }
 elseif ($Mora == 1 && $Ciclo == 94 ) {
    require_once "models/asignacion/m1c94.php";
     
     header("Location: $_SERVER[HTTP_REFERER]");
 }elseif ($Mora == 2 && $Ciclo == 94 ) {
     require_once "models/asignacion/m2c94.php";
      
      header("Location: $_SERVER[HTTP_REFERER]");
  } elseif ($Mora == 3 && $Ciclo == 94 ) {
     require_once "models/asignacion/m3c94.php";
      
      header("Location: $_SERVER[HTTP_REFERER]");
  }
  elseif ($Mora == 4 && $Ciclo == 94 ) {
    require_once "models/asignacion/m4c94.php";
     
     header("Location: $_SERVER[HTTP_REFERER]");
 } elseif ($Mora == 5 && $Ciclo == 94 ) {
    require_once "models/asignacion/m5c94.php";
     
     header("Location: $_SERVER[HTTP_REFERER]");
 }
  elseif ($Mora == 1 && $Ciclo == 46 ) {
    require_once "models/asignacion/m1c46.php";
     
     header("Location: $_SERVER[HTTP_REFERER]");
 }elseif ($Mora == 2 && $Ciclo == 46 ) {
     require_once "models/asignacion/m2c46.php";
      
      header("Location: $_SERVER[HTTP_REFERER]");
  } elseif ($Mora == 3 && $Ciclo == 46 ) {
     require_once "models/asignacion/m3c46.php";
      
      header("Location: $_SERVER[HTTP_REFERER]");
  } elseif ($Mora == 4 && $Ciclo == 46 ) {
    require_once "models/asignacion/m4c46.php";
     
     header("Location: $_SERVER[HTTP_REFERER]");
 } elseif ($Mora == 5 && $Ciclo == 46 ) {
    require_once "models/asignacion/m5c46.php";
     
     header("Location: $_SERVER[HTTP_REFERER]");
 }
 elseif ($Mora == 1 && $Ciclo == 48 ) {
    require_once "models/asignacion/m1c48.php";
     
     header("Location: $_SERVER[HTTP_REFERER]");
 }elseif ($Mora == 2 && $Ciclo == 48 ) {
     require_once "models/asignacion/m2c48.php";
      
      header("Location: $_SERVER[HTTP_REFERER]");
  } elseif ($Mora == 3 && $Ciclo == 48 ) {
     require_once "models/asignacion/m3c48.php";
      
      header("Location: $_SERVER[HTTP_REFERER]");
  }
  elseif ($Mora == 4 && $Ciclo == 48 ) {
    require_once "models/asignacion/m4c48.php";
     
     header("Location: $_SERVER[HTTP_REFERER]");
 }
 elseif ($Mora == 5 && $Ciclo == 48 ) {
    require_once "models/asignacion/m5c48.php";
     
     header("Location: $_SERVER[HTTP_REFERER]");
 }
else {
    echo "Prueba";
}
}catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
}