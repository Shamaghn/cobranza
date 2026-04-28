<?php
$usuario  = "ywftzdct_ongs";
$password = "temp%12355";
$servidor = "50.31.177.117:3306";
$basededatos = "ywftzdct_cobranza";

$con = mysqli_connect($servidor, $usuario, $password) or die("No se ha podido conectar al Servidor");
mysqli_query($con,"SET SESSION collation_connection ='utf8_unicode_ci'");
$db = mysqli_select_db($con, $basededatos) or die("Upps! Error en conectar a la Base de Datos");

$archivotmp = $_FILES['dataCliente']['tmp_name'];
$lineas = file($archivotmp);

// Elimina la primera línea del archivo (cabecera)
unset($lineas[0]);

$insertarData = "INSERT INTO carterainternamovil (
    factura,
    customer,
    cuenta,
    cliente,
    identidad,
    tel_contacto,
    mincel,
    maxcel,
    email,
    ciclo,
    numero_factura,
    generada,
    emision,
    vencimiento,
    dias_vencida,
    criterio,
    mora,
    saldo,
    ultimopago,
    facturasmora,
    facturaspagadas,
    contrato,
    canal
) VALUES";

foreach ($lineas as $linea) {
    $datos = explode(";", $linea);
   
   // Evita la inyección de SQL escapando los valores
$valores = array_map(function($valor) use ($con) {
    return mysqli_real_escape_string($con, $valor);
}, $datos);


    $insertarData .= "(
        '$valores[0]',
        '$valores[1]',
        '$valores[2]',
        '$valores[3]',
        '$valores[4]',
        '$valores[5]',
        '$valores[6]',
        '$valores[7]',
        '$valores[8]',
        '$valores[9]',
        '$valores[10]',
        '$valores[11]',
        '$valores[12]',
        '$valores[13]',
        '$valores[14]',
        '$valores[15]',
        '$valores[16]',
        '$valores[17]',
        '$valores[18]',
        '$valores[19]',
        '$valores[20]',
        '$valores[21]',
        '$valores[22]'
    ),";
}

// Elimina la última coma de la consulta SQL
$insertarData = rtrim($insertarData, ",");

// Ejecuta la consulta una vez fuera del bucle
mysqli_query($con, $insertarData);

if($insertarData > 1){
    header("Location: $_SERVER[HTTP_REFERER]"); 
}
?>
