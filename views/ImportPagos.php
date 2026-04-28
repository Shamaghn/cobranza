<?php session_start(); 

if (!isset($_SESSION['CodEmpleado'])) {
  header("Location:login");
  exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php include_once 'views/partes/alertas.php'; ?>
  
  <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.querySelector(".img-button").addEventListener("click", function(event) {
                event.preventDefault(); // Evita el envío del formulario por defecto
                Swal.fire({
                    title: '¿Está seguro que desea borrar la data pagos?',
                    text: "¡No podrás revertir esto!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Sí, borrar',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Si el usuario confirma, envía el formulario
                        this.closest("form").submit();
                    }
                });
            });
        });
    </script>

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
            <h1>Pagos</h1>
          
          </div>

          <style>
        .img-button {
            background: none; /* Elimina el fondo */
            border: none;     /* Elimina el borde */
            padding: 0;       /* Elimina el padding */
            cursor: pointer;  /* Cambia el cursor a puntero */
        }
    </style>

          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
<form method="POST" action="eliminarpagos" enctype="multipart/form-data">
 <button type="submit" class="img-button" name = "borrar" title="Borrar data de la tabla pagos" >
            <img src="views/img/datadelete.png" alt="Una imagen en línea" width="60" height="60">
            </button>  
            </form>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>


    <section class="content">

<!-- Default box -->
<div class="card">
  <div class="card-header">
    <h3 class="card-title">Cargar pagos...</h3>

    <div class="card-tools">
      <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
        <i class="fas fa-minus"></i>
      </button>
   
    </div>
  </div>
  <div class="card-body">
  <form method="POST" action="models/ImportPagos.php" enctype="multipart/form-data">
  <div class="row">
                <div class="col-12">
                      <!-- text input -->
                      <div class="form-group">
             
                        <input type="file" name="dataCliente" id="file-input">
                       
                      </div>
                    </div>

                    <div class="col-2">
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
                    <th>CUSTOMER_ID</th>
                    <th>SALDO REAL $</th>
                    <th>PAGO $</th>
                    <th>% PAGADO</th>
                  </tr>
                  </thead>
                  <tbody>
                  <?php require_once "models/Pagos.php"; ?>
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
