<?php
include_once "views/partes/alertas.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $Cod = $_POST['cont'] ?? 0;
    $mora = $_POST ['mora'] ?? 0;
    $cliente = $_POST ['cli'] ?? 0;
    $sald = $_POST ['saldo'] ?? 0;
    $telc = $_POST ['tel'] ?? 0;
 
}

 if ($mora < 31) {

  $params=array(
    'token' => 'jt3jr9xit4gbtkot',
    'to' => $telc,
    'body' => 'Buen día, sr@' . ' ' . $cliente . ' ' . ' Le saludamos de las oficinas de CLARO HONDURAS para informarle su factura pendiente por el valor de ' . ' ' .$sald.' '.' el cual solicitamos realizar su pago de forma inmediata y así evitar la suspensión de sus servicios.
    Agradeciéndole su pago.
    Gracias'
    );
    
    $curl = curl_init();
    curl_setopt_array($curl, array(
      CURLOPT_URL => "https://api.ultramsg.com/instance68693/messages/chat",
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => "",
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 30,
      CURLOPT_SSL_VERIFYHOST => 0,
      CURLOPT_SSL_VERIFYPEER => 0,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => "POST",
      CURLOPT_POSTFIELDS => http_build_query($params),
      CURLOPT_HTTPHEADER => array(
        "content-type: application/x-www-form-urlencoded"
      ),
    ));
    
    $response = curl_exec($curl);
    $err = curl_error($curl);
    
    curl_close($curl);
    
     $alerta = "<script>Swal.fire({
    title: 'Éxito',
    text: 'Se envio correctamente la notificación via WhatsApp',
    icon: 'success'
}).then(() => {
    window.location.href = '$_SERVER[HTTP_REFERER]';
});</script>";
    
    if ($err) {
        echo "cURL Error #:" . $err;
      } 

 } elseif ($mora >= 31 && $mora <= 90)  {

  $params=array(
    'token' => 'jt3jr9xit4gbtkot',
    'to' => $telc,
    'body' => '   Buen día, sr' . ' ' . $cliente . ' ' . ' Le saludamos de las oficinas de CLARO HONDURAS para informarle su factura vencida con 2 cuotas pendientes por el valor de  ' . ' ' .$sald.' '.'  el cual solicitamos realizar su pago de forma inmediata y de esta forma poder reactivar sus servicios, también le ofrecemos la opción de un arreglo de pago o un descuento para que pueda poner al día su cuenta.
    Agradeciéndole su pago.
    Gracias'
    );


    $curl = curl_init();
    curl_setopt_array($curl, array(
      CURLOPT_URL => "https://api.ultramsg.com/instance68693/messages/chat",
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => "",
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 30,
      CURLOPT_SSL_VERIFYHOST => 0,
      CURLOPT_SSL_VERIFYPEER => 0,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => "POST",
      CURLOPT_POSTFIELDS => http_build_query($params),
      CURLOPT_HTTPHEADER => array(
        "content-type: application/x-www-form-urlencoded"
      ),
    ));
    
    $response = curl_exec($curl);
    $err = curl_error($curl);
    
    curl_close($curl);
    
    if ($err) {
        echo "cURL Error #:" . $err;
      } 


 } elseif ($mora > 90) {
  $params=array(
    'token' => 'jt3jr9xit4gbtkot',
    'to' => $telc,
    'body' => 'Buen día, sr@' . ' ' . $cliente . ' ' . ' Le saludamos de las oficinas de CLARO HONDURAS para informarle su factura vencida con más de 3 cuotas pendientes por el valor de' . ' . "$" . ' .$sald.' '.' el cual solicitamos realizar su pago de forma inmediata, También recuerde que le ofrecemos un descuento para que pueda poner al día su cuenta y evite se le sigan generando más inconvenientes.
    Agradeciéndole su pago.
    Gracias'
    );
    
    $curl = curl_init();
    curl_setopt_array($curl, array(
      CURLOPT_URL => "https://api.ultramsg.com/instance68693/messages/chat",
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => "",
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 30,
      CURLOPT_SSL_VERIFYHOST => 0,
      CURLOPT_SSL_VERIFYPEER => 0,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => "POST",
      CURLOPT_POSTFIELDS => http_build_query($params),
      CURLOPT_HTTPHEADER => array(
        "content-type: application/x-www-form-urlencoded"
      ),
    ));
    
    $response = curl_exec($curl);
    $err = curl_error($curl);
    
    curl_close($curl);
    
    if ($err) {
        echo "cURL Error #:" . $err;
      } 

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
    