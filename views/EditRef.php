<?php 
session_start(); 

if (!isset($_SESSION['CodEmpleado'])) {
  header("Location: login");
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
  </aside>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Datos del cliente</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="asignaciones">Asignaciones</a></li>
              <li class="breadcrumb-item active">Datos del cliente</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">

      <form method="POST" action="SaveEditRef" class="content">
        <div class="card card-warning">
          <div class="card-header">
            <h3 class="card-title">Edición de Referencias</h3>
          </div>
          <div class="card-body">
            <?php include_once "models/PerfilCliente.php"; ?>
            <?php 
            if (count($results4) > 0) {
              foreach ($results4 as $row) {
            ?>
            <div class="row">
              <div class="col-3">
                <div class="form-group">
                  <label>NOMBRE REF 1:</label>
                  <input type="text" class="form-control" id="ref1" name="ref1" value="<?php echo htmlspecialchars(trim($row['NOMBRE_REF_1'])); ?>">
                </div>
              </div>
              <div class="col-3">
                <div class="form-group">
                  <label>TELEF REF 1:</label>
                  <input type="text" class="form-control" id="tel1" name="tel1" value="<?php echo htmlspecialchars(trim($row['TELEF_REF_1'])); ?>">
                </div>
              </div>
              <div class="col-3">
                <div class="form-group">
                  <label>NOMBRE REF 2:</label>
                  <input type="text" class="form-control" id="ref2" name="ref2" value="<?php echo htmlspecialchars(trim($row['NOMBRE_REF_2'])); ?>">
                </div>
              </div>
              <div class="col-3">
                <div class="form-group">
                  <label>TELEF REF 2:</label>
                  <input type="text" class="form-control" id="tel2" name="tel2" value="<?php echo htmlspecialchars(trim($row['TELEF_REF_2'])); ?>">
                </div>
              </div>
              <div class="col-3">
                <div class="form-group">
                  <label>NOMBRE REF 3:</label>
                  <input type="text" class="form-control" id="ref3" name="ref3" value="<?php echo htmlspecialchars(trim($row['NOMBRE_REF_3'])); ?>">
                </div>
              </div>
              <div class="col-3">
                <div class="form-group">
                  <label>TELEF REF 3:</label>
                  <input type="text" class="form-control" id="tel3" name="tel3" value="<?php echo htmlspecialchars(trim($row['TELEF_REF_3'])); ?>">
                </div>
              </div>
              <div class="col-3" style="display: none;">
                <div class="form-group">
                  <label>CUS:</label>
                  <input type="text" class="form-control" id="cus" name="cus" value="<?php echo htmlspecialchars(str_replace(' ', '', $row['CUS'])); ?>">
                </div>
              </div>
            </div>
            <?php 
              }
            } 
            ?>
            <button class="btn btn-success">Guardar Referencias</button>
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
<?php include_once "partes/js.php"; ?>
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
<?php include_once "partes/js_tables.php"; ?>
</html>
