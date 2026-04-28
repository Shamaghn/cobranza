<?php session_start(); 

if (!isset($_SESSION['CodEmpleado'])) {
  header("Location:login");
  exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<?php include_once "partes/head.php"; ?>
</head>
<body class="hold-transition sidebar-mini">
<!-- Site wrapper -->
<div class="wrapper">
<?php include_once "partes/preloader.php"; ?>
  <!-- Preloader -->
<?php include_once "partes/alertas.php"; ?>

  <!-- Navbar -->
  <?php include_once "partes/navbar.php"; ?>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <?php include_once "partes/brand.php"; ?>

      <!-- Sidebar Menu -->
     <?php require_once "partes/menu.php"; ?>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Backup</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="inicio">Inicio</a></li>
              <li class="breadcrumb-item active">Backup</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">


    

        
      


        



            <form method="POST" action="BackupE" class="content"  onsubmit="return validarFormulario()">
      
            <div class="card card-warning">
              <div class="card-header">
                <h3 class="card-title">Backup's</h3>
              </div>
              <div class="card-body">
              
                <div class="row">
                  
                         
                        <div class="col-3">
                      <!-- text input -->
                      <div class="form-group">
                        <label>MORA:</label>
                        <select class="custom-select form-control-border"   id="b" name="b">
                        <option Value="">Elija una opción</option>
<option Value="1">Crea Backup de asignaciones</option>
<option Value="2">Crea Backup de cartera</option>
<option Value="3">Crea Backup de pagos</option>
<option Value="4">Crea Backup DB</option>
</select>
                      </div>
                    </div>

   <!--
                    <div class="col-3">
                       text input
                      <div class="form-group">
                        <label>CICLO:</label>
                        <select class="custom-select form-control-border"   id="nomen" name="nomen">
                        <option Value="">Elija un ciclo</option>
<option Value="93">93</option>
<option Value="94">94</option>
<option Value="46">46</option>
<option Value="48">48</option>
</select>
                      </div> -->
                    </div>
            





                    </div>
                  

                    <div class="col-3">
                      <!-- text input -->
                      <div class="form-group">
                      <button type="submit" class="btn btn-success">Generar Backup</button>
                      </div>
                    </div> 


                    
                  
                </div>

           
              </div>
              </form>
              
    
    </section>
    <!-- /.content --> 
  </div>
  <!-- /.content-wrapper -->

  <?php include_once "partes/footer.php"; ?>

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->

<!-- jQuery -->
<?php include_once "partes/js.php";?>
<script>
$(function () {
  bsCustomFileInput.init();
});
</script>



<script>
function validarFormulario() {

    var Gestion = document.getElementById("Gestion").value;



    if (Gestion === "") {

      $(function() {
    var Toast = Swal.mixin({
      toast: true,
      position: 'top-end',
      showConfirmButton: false,
      timer: 4000
    });

    $(document).ready(function() {
            // Tu código de alerta aquí
            Toast.fire({
                icon: 'error',
                title: 'Favor ingresar la gestión'
            });
        });
  });
        return false;
    }

    
    return true;
}
</script>

</body>
<?php include_once "partes/js_tables.php";?>
</html>
