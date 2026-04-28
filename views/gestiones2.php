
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
            <h1>Dashboard</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="Inicio">Inicio</a></li>
              <li class="breadcrumb-item active">Dashboard</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

 
  
    <!-- Main content -->
    <section class="content">




      <!-- Default box -->

       
        <div class="card-body">


        <div class="col-md-12">
          
          <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title">Administración de Nomenclatura</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form form method="POST" action="models/SaveNomen.php">
                <div class="card-body">
                  <div class="form-group">
                    <label for="exampleInputEmail1">Tipo de Nomenclatura</label>
                    <input type="text" class="form-control" id="descnomen" name="descnomen" placeholder="Ingrese la Nomenclatura a registrar">
                  </div>
                
                </div>
                <!-- /.card-body -->

                <div class="card-footer">
                  <button type="submit" class="btn btn-primary">Registrar</button>
                </div>
              </form>

              <div class="card-body">
                <table id="TblCartera" class="table table-bordered table-striped">
                  <thead>
                  <tr>
                    <th>ID</th>
                    <th>DESCRIPCIÓN</th>
                    <th>ACCIÓN</th>
                  </tr>
                  </thead>
                  <tbody>
              
<?PHP include_once "models/Nomenclatura.php"; ?>
                  </tbody>
                </table>


              </div>

            </div>
     
          </div>
        </div>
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
</body>

<?php include_once "partes/js_tables.php";?>
</html>
