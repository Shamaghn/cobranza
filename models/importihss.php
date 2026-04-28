<?php

error_reporting(0);
$usuario  = "ywftzdct_ongs";
$password = "temp%12355";
$servidor = "50.31.177.117:3306";
$basededatos = "ywftzdct_cobranza";
$con = mysqli_connect($servidor, $usuario, $password) or die("No se ha podido conectar al Servidor");
mysqli_query($con,"SET SESSION collation_connection ='utf8_unicode_ci'");
$db = mysqli_select_db($con, $basededatos) or die("Upps! Error en conectar a la Base de Datos");





$tipo       = $_FILES['dataCliente']['type'];
$tamanio    = $_FILES['dataCliente']['size'];
$archivotmp = $_FILES['dataCliente']['tmp_name'];
$lineas     = file($archivotmp);

$i = 0;

foreach ($lineas as $linea) {
    $cantidad_registros = count($lineas);
    $cantidad_regist_agregados =  ($cantidad_registros - 1);

    if ($i != 0) {

        $datos = explode(";", $linea);
       
$IDENTIDAD = !empty($datos[0]) ? ($datos[0]) : '';
$NOMBRE	    = !empty($datos[1]) ? ($datos[1]) : '';
$EMPRESA  = !empty($datos[2]) ? ($datos[2]) : '';
$RAZON	        = !empty($datos[3]) ? ($datos[3]) : '';
$RTN	            = !empty($datos[4]) ? ($datos[4]) : '';
$DIREMP	    = !empty($datos[5]) ? ($datos[5]) : '';      
$TELEMP	        = !empty($datos[6]) ? ($datos[6]) : '';
$CIUDAD	        = !empty($datos[7]) ? ($datos[7]) : '';
$TEL	= !empty($datos[8]) ? ($datos[8]) : '';
$MOVIL	= !empty($datos[9]) ? ($datos[9]) : '';
$DIREC2	            = !empty($datos[10]) ? ($datos[10]) : '';


		
if( !empty($celular) ){
    $checkemail_duplicidad = ("SELECT IDENTIDAD  FROM BaseIHSS WHERE IDENTIDAD ='".($celular)."' ");
            $ca_dupli = mysqli_query($con, $checkemail_duplicidad);
            $cant_duplicidad = mysqli_num_rows($ca_dupli);
        }   

//No existe Registros Duplicados
if ( $cant_duplicidad == 0 ) { 

$insertarData = "INSERT INTO BaseIHSS( 
  IDENTIDAD,
  NOMBRE,
  EMPRESA,
  RAZON,
  RTN,
  DIREMP,
  TELEMP,
  CIUDAD,
  TEL,
  MOVIL,
  DIREC2
) VALUES(
    '$IDENTIDAD',
'$NOMBRE',
'$EMPRESA',
'$RAZON',
'$RTN',
'$DIREMP',
'$TELEMP',
'$CIUDAD',
'$TEL',
'$MOVIL',
'$DIREC2'

)";
mysqli_query($con, $insertarData);
header("Location: $_SERVER[HTTP_REFERER]");  
} 
/**Caso Contrario actualizo el o los Registros ya existentes*/
else{
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
    
    } 
  }

 $i++;
}

?>
