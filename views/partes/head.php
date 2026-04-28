<script>
let timeout;

function resetTimeout() {
    clearTimeout(timeout);
    // Establece un nuevo temporizador de 10 minutos (600000 milisegundos)
    timeout = setTimeout(() => {
        window.location.href = 'cerrar'; // Redirige a la página de cierre de sesión
    }, 600000); // 10 minutos en milisegundos
}

// Reinicia el temporizador cuando el usuario interactúe con la página
window.onload = resetTimeout;
document.onmousemove = resetTimeout;
document.onkeypress = resetTimeout;
document.onscroll = resetTimeout;
</script>



<meta charset="utf-8">

  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
<meta http-equiv="Pragma" content="no-cache">
<meta http-equiv="Expires" content="0">

  <title>SIGCA | SISTEMA INTEGRAL PARA LA GESTIÓN DE CARTERAS</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="views/plugins/familyfont.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="views/plugins/fontawesome-free/css/all.min.css">
  <script src="views/plugins/ffa37fc3ee.js" crossorigin="anonymous"></script>
  <!-- Ionicons -->
  <link rel="stylesheet" href="views/plugins/ionicons.min.css">
  <!-- Tempusdominus Bootstrap 4 -->
  <link rel="stylesheet" href="views/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
  <!-- iCheck -->
  <link rel="stylesheet" href="views/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- JQVMap -->
  <link rel="stylesheet" href="views/plugins/jqvmap/jqvmap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="views/css/adminlte.min.css">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="views/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
  <!-- Daterange picker -->
  <link rel="stylesheet" href="views/plugins/daterangepicker/daterangepicker.css">
  <!-- summernote -->
  <link rel="stylesheet" href="views/plugins/summernote/summernote-bs4.min.css">
  <link rel="stylesheet" href="views/plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css">
  <!-- Toastr -->
  <link rel="stylesheet" href="views/plugins/toastr/toastr.min.css">
  <link rel="stylesheet" href="views/plugins/bootstrap4-duallistbox/bootstrap-duallistbox.min.css">

  <link rel="stylesheet" href="views/plugins/bs-stepper/css/bs-stepper.min.css">
  <!-- dropzonejs -->
  <link rel="stylesheet" href="views/plugins/dropzone/min/dropzone.min.css">
  <link rel="stylesheet" href="views/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- Bootstrap Color Picker -->
  <link rel="stylesheet" href="views/plugins/bootstrap-colorpicker/css/bootstrap-colorpicker.min.css">
  <!-- Select2 -->
  <link rel="stylesheet" href="views/plugins/select2/css/select2.min.css">
  <link rel="stylesheet" href="views/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">

  <script>
        document.addEventListener("DOMContentLoaded", function () {
            // Empuja el estado actual al historial para manipularlo
            window.history.pushState(null, "", window.location.href);
            
            // Detecta el evento de popstate para evitar la navegación hacia atrás
            window.onpopstate = function() {
                window.history.pushState(null, "", window.location.href);
            };
        });
    </script>