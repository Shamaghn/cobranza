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
            <h1>Importar cartera interna | fija</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Importar cartera interna | fija</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>


    <section class="content">

<!-- Default box -->
<div class="card">
  <div class="card-header">
    <h3 class="card-title">Cargar cartera interna...</h3>

    <div class="card-tools">
      <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
        <i class="fas fa-minus"></i>
      </button>
      <button type="button" class="btn btn-tool" data-card-widget="remove" title="Remove">
        <i class="fas fa-times"></i>
      </button>
    </div>
  </div>
  <div class="card-body">
  <form method="POST" action="models/importarinternaf.php" enctype="multipart/form-data">
  <div class="row">
                <div class="col-12">
                      <!-- text input -->
                      <div class="form-group">
             
                        <input type="file" name="dataCliente" id="file-input">
                       
                      </div>
                    </div>

                    <div class="col-3">
                      <!-- text input -->
                      <div class="form-group">
                      <button type="submit" class="btn btn-block btn-success" name="subir" >Importar</button>
                       
                      </div>
                    </div>
                  
                   
                </div>
                </form>
  </div>
</div>

</section>

    <!-- Main content -->
    <section class="content">

      <!-- Default box -->
      <div class="card">
        <div class="card-header">
          <h3 class="card-title"></h3>

          <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
              <i class="fas fa-minus"></i>
            </button>
            <button type="button" class="btn btn-tool" data-card-widget="remove" title="Remove">
              <i class="fas fa-times"></i>
            </button>
          </div>
        </div>
        <div class="card-body">
        
        <table id="TblCartera" class="table table-bordered table-striped">
                  <thead>
                  <tr>
                    <th>CONTRATO</th>
                    <th>CLIENTE</th>
                    <th>TECNOLOGIA</th>
                    <th>SALDO</th>
                    <th>MORA</th>
                  </tr>
                  </thead>
                  <tbody>
                  <?php require_once "models/carterainf.php"; ?>
                  </tbody>
                </table>

        </div>
      </div>

    </section>

  </div>


 <?php include_once "partes/footer.php"; ?>

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">

  </aside>

</div>


<!-- jQuery -->

<?php include_once "partes/js_tables.php";?>
</body>

</html>
