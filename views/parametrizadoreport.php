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
                        <h1>Reporte Diario</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="Inicio">Inicio</a></li>
                            <li class="breadcrumb-item active">Reporteria Diaria</li>
                        </ol>
                    </div>
                </div>
            </div><!-- /.container-fluid -->
        </section>

        <!-- Main content -->
        <section class="content">

            <!-- Default box -->


            <div class="card-body">


                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title"></h3>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">
                        <table id="TblCartera" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>USUARIO </th>
                                    <th>NOMBRE</th>
                                    <th>CICLO</th>
                                    <th>FECHA GESTIÓN</th>
                                    <th>MORA</th>
                                    <th>CUSTOMER</th>
                                    <th>IDENTIDAD</th>
                                    <th>CLIENTE</th>
                                    <th>EMAIL</th>



                                    <th>SALDO</th>
                                    <th>NOMENCLATURA HOMOLOGADA</th>

                                    <th>NOMENCLATURA</th>

                                    <th>FECHA COMPROMISO</th>
                                    <th>DES. GESTIÓN</th>
                                    <th>CONTRATO ONBASE</th>
                                    <th>REFERENCIAS</th>
                                    <th>TEL. NUEVO 1</th>
                                    <th>TEL. NUEVO 2</th>
                                    <th>NOMBRE REF 1</th>
                                    <th>TEL REF 1</th>

                                    <th>NOMBRE REF 2</th>
                                    <th>TEL REF 2</th>
                                    <th>NOMBRE REF 3</th>
                                    <th>TEL REF 3</th>

                                </tr>
                            </thead>
                            <tbody>
                                <?php include_once 'models/parametrizado.php'; ?>
                            </tbody>
                        </table>


                    </div>
                    <!-- /.card-body -->
                </div>


            </div>
            <!-- /.card-body -->

            <!-- /.card-footer-->

            <!-- /.card -->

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
</body>

<?php include_once "partes/js_tables.php"; ?>

</html>