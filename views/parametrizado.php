
<?php session_start(); 

if (!isset($_SESSION['CodEmpleado'])) {
  header("Location:login");
  exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php include_once "partes/head.php"; ?>
</head>
<body class="hold-transition sidebar-mini">
<!-- Site wrapper -->

<div class="wrapper">
<?php include_once "partes/preloader.php"; ?>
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
            <h1>Reporte Parametrizado</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="Inicio">Inicio</a></li>
              <li class="breadcrumb-item active">Reporteria Parametrizada</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">

      <!-- Default box -->

      <form method="POST" action="Parametrizadoreport" class="content"   onsubmit="return validarFormulario()">
      <div class="card card-warning">
              <div class="card-header">
                <h3 class="card-title"></h3>
              </div>
              <div class="card-body">
           
                <div class="row">
                  
             
                    <div class="col-3">
                      <!-- text input -->
                      <div class="form-group">
                        <label>Fecha Inicio:</label>
                        <input type="date" name="finicio"  id="finicio" class="form-control">
                      </div>
                    </div> 


                    <div class="col-3">
                      <!-- text input -->
                      <div class="form-group">
                        <label>Fecha Fin:</label>
                        <input type="date" name="ffin"  id="ffin" class="form-control">
                      </div>
                    </div> 

                    </div>
                  
                    <div class="col-3">
                      <!-- text input -->
                      <div class="form-group">
                      <button type="submit" class="btn btn-success">Generar Reporte</button>
                      </div>
                    </div> 
                  
                </div>

            
              </div>

              </form>
        <!-- /.card-body -->
    
        <!-- /.card-footer-->
  
      <!-- /.card -->

    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  <?php include_once "partes/footer.php";?>
  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->

<script>
$(function () {
  bsCustomFileInput.init();
});
</script>


<script>
function validarFormulario() {

    var inicio = document.getElementById("finicio").value;
    var fin = document.getElementById("ffin").value;



    if (inicio === "" || fin === "") {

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
                title: 'Favor revisar fechas'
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
