<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
set_time_limit(300);

$usuario  = "ywftzdct_ongs";
$password = "temp%12355";
$servidor = "50.31.177.117:3306";
$basededatos = "ywftzdct_cobranza";

$con = mysqli_connect($servidor, $usuario, $password);
if (!$con) {
    die("No se ha podido conectar al Servidor: " . mysqli_connect_error());
}
mysqli_query($con, "SET SESSION collation_connection ='utf8_unicode_ci'");
$db = mysqli_select_db($con, $basededatos);
if (!$db) {
    die("Upps! Error en conectar a la Base de Datos: " . mysqli_error($con));
}

$tipo       = $_FILES['dataCliente']['type'];
$tamanio    = $_FILES['dataCliente']['size'];
$archivotmp = $_FILES['dataCliente']['tmp_name'];
$lineas     = file($archivotmp);

if ($lineas === false) {
    die("Error al leer el archivo.");
}
 
$i = 0;
$registros_importados = 0;
$registros_duplicados = 0;
$errores = 0;

foreach ($lineas as $linea) {
    $cantidad_registros = count($lineas);
    $cantidad_regist_agregados = ($cantidad_registros - 1);

    if ($i != 0) {
        $datos = explode(";", $linea);

        $CUSTOMER_ID               = !empty($datos[0]) ? mysqli_real_escape_string($con, $datos[0]) : '';
        $DIASMORA                  = !empty($datos[1]) ? mysqli_real_escape_string($con, $datos[1]) : '';

        $MORA                      = !empty($datos[2]) ? mysqli_real_escape_string($con, $datos[2]) : '';
		$SALDO                     = !empty($datos[3]) ? mysqli_real_escape_string($con, $datos[3]) : '';
        $SALDO_REAL              = !empty($datos[4]) ? mysqli_real_escape_string($con, $datos[4]) : '';

        $PAGO                = !empty($datos[5]) ? mysqli_real_escape_string($con, $datos[5]) : '';
		$FECHAPAGO                = !empty($datos[6]) ? mysqli_real_escape_string($con, $datos[6]) : '';
        $PAGOREAL               = !empty($datos[7]) ? mysqli_real_escape_string($con, $datos[7]) : '';

        $FECHANC               = !empty($datos[8]) ? mysqli_real_escape_string($con, $datos[8]) : '';
		$VALORNC               = !empty($datos[9]) ? mysqli_real_escape_string($con, $datos[9]) : '';
        $VALORNCREAL              = !empty($datos[10]) ? mysqli_real_escape_string($con, $datos[10]) : '';
       

        $MOTIVONOTA               = !empty($datos[11]) ? mysqli_real_escape_string($con, $datos[11]) : '';
        $CUENTAREC              = !empty($datos[12]) ? mysqli_real_escape_string($con, $datos[12]) : '';

        $CUENTARECUPERADA                = !empty($datos[13]) ? mysqli_real_escape_string($con, $datos[13]) : '';

        // Inicializa la variable para evitar el error de "variable no definida"
        $cant_duplicidad = 0;

        if (!empty($CUENTA)) {
            $checkemail_duplicidad = "SELECT CUSTOMER_ID FROM TblPagos WHERE CUSTOMER_ID ='".($CUSTOMER_ID )."' ";
            $ca_dupli = mysqli_query($con, $checkemail_duplicidad);
            if (!$ca_dupli) {
                die("Error en la consulta de duplicidad: " . mysqli_error($con));
            }
            $cant_duplicidad = mysqli_num_rows($ca_dupli);
        }

        // No existe Registros Duplicados
        if ($cant_duplicidad == 0) {
            $insertarData = "INSERT INTO TblPagos( 
                CUSTOMER_ID,
                   DIASMORA,
                   MORA,
                   SALDO,
                   SALDO_REAL,
                   PAGO,
                   FECHAPAGO,
                   PAGOREAL,
                   FECHANC,
                   VALORNC,
                   VALORNCREAL,
                   MOTIVONOTA
                ) VALUES(
                    '$CUSTOMER_ID',
                    '$DIASMORA',
                    '$MORA',
                    '$SALDO',
                    '$SALDO_REAL',
                    '$PAGO',
                    '$FECHAPAGO',
                    '$PAGOREAL',
                    '$FECHANC',
                    '$VALORNC',
                    '$VALORNCREAL',
                    '$MOTIVONOTA'
                )";

            if (!mysqli_query($con, $insertarData)) {
                echo "Error en la consulta de inserción en la línea $i: " . mysqli_error($con) . "<br>";
                $errores++;
            } else {
                $registros_importados++;
            }
        } else {
            $registros_duplicados++;
        }
    }
    $i++;
}

header("Location: " . $_SERVER['HTTP_REFERER']); 

mysqli_close($con);
?>
