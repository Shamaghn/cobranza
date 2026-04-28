
<?php session_start(); 

if (!isset($_SESSION['CodEmpleado'])) {
  header("Location:login");
  exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php include_once "partes/alertas.php"; ?>

<?php include_once "partes/head.php"; ?>
</head>
<body class="hold-transition sidebar-mini">
<!-- Site wrapper -->



<div class="wrapper">
<?php include_once "partes/preloader.php"; ?>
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
            <h1>    GESTIÓN DE USUARIOS</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="inicio">Inicio</a></li>
              <li class="breadcrumb-item active">Usuarios</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    </section>
<section class="content">
        <div class="card-body">
            <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title">Agregar nuevo usuario</h3>
              </div>
              <div class="card-body">
                
              <form method="POST" action="models/SaveUser.php" class="content" onsubmit="return validarFormulario()" >
              <div class="row">
             
                    <div class="col-3">
                      <!-- text input -->
                      <div class="form-group">
                        <label>CODIGO DE EMPLEADO:</label>
                        <input type="text" name="Cempleado"  id="Cempleado"  class="form-control">
                      </div>
                    </div> 
                    <div class="col-3">
                      <!-- text input -->
                      <div class="form-group">
                        <label>NOMBRE DE EMPLEADO:</label>
                        <input type="text" name="nempleado"   id="nempleado" class="form-control">
                      </div>
                    </div> 
                    <div class="col-3">
                      <!-- text input -->
                      <div class="form-group">
                        <label>ESTADO:</label>
                        <select class="custom-select form-control-border"   id="perfil" name="perfil">
                        <option Value="">Elegir Perfil de usuario</option>
<option Value="1">Administrador</option>
<option Value="2">Gestor</option>
</select>
                      </div>
                    </div> 
                    <div class="col-3">
                      <!-- text input -->
                      <div class="form-group">
                        <label>ESTADO:</label>
                        <select class="custom-select form-control-border"  id="estad" name="estad">
                        <option Value="">Elegir estado de usuario</option>
<option Value="2">Activo</option>
<option Value="1">Desactivo</option>
</select>
                      </div>
                    </div> 

                

                    <div class="col-3">
                      <!-- text input -->
                      <div class="form-group">
           
                      <button type="submit" class="btn btn-success">Guardar Gestión</button>

                    
                     
                      </div>
                    </div> 

                  
                    </div> 
              </form>
              </div>
            </div>
        </div>
    </section>


  



    


    
    

    <section class="content">

      <!-- Default box -->

       
        <div class="card-body">


            <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title">Usuarios creados</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table id="TblCartera" class="table table-bordered table-striped">
                  <thead>
                  <tr>
                    <th>CODIGO DE EMPLEADO</th>
                    <th>NOMBRE DE EMPLEADO</th>
                    <th>PERFIL</th>
                    <th>ESTADO</th>
                    <th>ACCIONES</th>
                  

                  </tr>
                  </thead>
                  <tbody>
                  <?php require_once "models/user.php"; ?>
                  </tbody>
                </table>


              </div>
              <!-- /.card-body -->
            </div>


        </div>
        <!-- /.card-body -->
    
        <!-- /.card-footer-->
  
      <!-- /.card -->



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
</body>


<?php include_once "partes/js_tables.php";
?>

<script>
function validarFormulario() {

    var Cempleado = document.getElementById("Cempleado").value;
    var nempleado = document.getElementById("nempleado").value;
    var perfil = document.getElementById("perfil").value;
    var estad = document.getElementById("estad").value;


    if (Cempleado === "") {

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
                title: 'Favor ingresar el codigo de empleado'
            });
        });
  });
        return false;
    }

    if (nempleado === "") {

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
                title: 'Favor ingresar el nombre de empleado'
            });
        });
  });
      return false;
}
    
    return true;
}
</script>




</html>
