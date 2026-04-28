<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
set_time_limit(900);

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

        $CodAsignacion       = !empty($datos[0]) ? mysqli_real_escape_string($con, $datos[0]) : '';
        $CUSTOMER_ID         = !empty($datos[1]) ? mysqli_real_escape_string($con, $datos[1]) : '';
        $CUENTA              = !empty($datos[2]) ? mysqli_real_escape_string($con, $datos[2]) : '';
        $CLIENTE             = !empty($datos[3]) ? mysqli_real_escape_string($con, $datos[3]) : '';
        $CEDULA              = !empty($datos[4]) ? mysqli_real_escape_string($con, $datos[4]) : '';
        $TELCONTACTO         = !empty($datos[5]) ? mysqli_real_escape_string($con, $datos[5]) : '';      
        $TELEF_1             = !empty($datos[6]) ? mysqli_real_escape_string($con, $datos[6]) : '';
        $TELEF_2             = !empty($datos[7]) ? mysqli_real_escape_string($con, $datos[7]) : '';
        $TELEFONO_NUEVO_1    = !empty($datos[8]) ? mysqli_real_escape_string($con, $datos[8]) : '';
        $TELEFONO_NUEVO_2    = !empty($datos[9]) ? mysqli_real_escape_string($con, $datos[9]) : '';
        $EMAIL               = !empty($datos[10]) ? mysqli_real_escape_string($con, $datos[10]) : '';
        $NOMBRE_REF_1        = !empty($datos[11]) ? mysqli_real_escape_string($con, $datos[11]) : '';
        $TELEF_REF_1         = !empty($datos[12]) ? mysqli_real_escape_string($con, $datos[12]) : '';
        $NOMBRE_REF_2        = !empty($datos[13]) ? mysqli_real_escape_string($con, $datos[13]) : '';
        $TELEF_REF_2         = !empty($datos[14]) ? mysqli_real_escape_string($con, $datos[14]) : '';
        $NOMBRE_REF_3        = !empty($datos[15]) ? mysqli_real_escape_string($con, $datos[15]) : '';
        $TELEF_REF_3         = !empty($datos[16]) ? mysqli_real_escape_string($con, $datos[16]) : '';
        $DEPARTAMENTO        = !empty($datos[17]) ? mysqli_real_escape_string($con, $datos[17]) : '';
        $MUNICIPIO           = !empty($datos[18]) ? mysqli_real_escape_string($con, $datos[18]) : '';
        $DIRECCION           = !empty($datos[19]) ? mysqli_real_escape_string($con, $datos[19]) : '';
        $CATEGORIA           = !empty($datos[20]) ? mysqli_real_escape_string($con, $datos[20]) : '';
        $BILLCYCLE           = !empty($datos[21]) ? mysqli_real_escape_string($con, $datos[21]) : '';
        $MORA                = !empty($datos[22]) ? mysqli_real_escape_string($con, $datos[22]) : '';
        $SALDO               = !empty($datos[23]) ? mysqli_real_escape_string($con, $datos[23]) : '';

        // Inicializa la variable para evitar el error de "variable no definida"
        $cant_duplicidad = 0;

        if (!empty($CUENTA)) {
            $checkemail_duplicidad = "SELECT COD_ID FROM asignacionmovil WHERE COD_ID ='".($CUENTA)."' ";
            $ca_dupli = mysqli_query($con, $checkemail_duplicidad);
            if (!$ca_dupli) {
                die("Error en la consulta de duplicidad: " . mysqli_error($con));
            }
            $cant_duplicidad = mysqli_num_rows($ca_dupli);
        }

        // No existe Registros Duplicados
        if ($cant_duplicidad == 0) {
            $insertarData = "INSERT INTO asignacionmovil( 
                COD_ID,
                CUSTOMER_ID,
                CUENTA,
                CLIENTE,
                CEDULA,
                TELCONTACTO,
                TELEF_1,
                TELEF_2,
                TELEFONO_NUEVO_1,
                TELEFONO_NUEVO_2,
                EMAIL,
                NOMBRE_REF_1,
                TELEF_REF_1,
                NOMBRE_REF_2,
                TELEF_REF_2,
                NOMBRE_REF_3,
                TELEF_REF_3,
                DEPARTAMENTO,
                MUNICIPIO,
                DIRECCION,
                CATEGORIA,
                BILLCYCLE,
                MORA,
                SALDO
            ) VALUES (
                '$CodAsignacion',
                '$CUSTOMER_ID',
                '$CUENTA',
                '$CLIENTE',
                '$CEDULA',
                '$TELCONTACTO',
                '$TELEF_1',
                '$TELEF_2',
                '$TELEFONO_NUEVO_1',
                '$TELEFONO_NUEVO_2',
                '$EMAIL',
                '$NOMBRE_REF_1',
                '$TELEF_REF_1',
                '$NOMBRE_REF_2',
                '$TELEF_REF_2',
                '$NOMBRE_REF_3',
                '$TELEF_REF_3',
                '$DEPARTAMENTO',
                '$MUNICIPIO',
                '$DIRECCION',
                '$CATEGORIA',
                '$BILLCYCLE',
                '$MORA',
                '$SALDO'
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
