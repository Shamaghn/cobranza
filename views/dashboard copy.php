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
        <center>

            <button class="btn btn-primary" id="ReporteEfectividad">Reporte de Efectividad</button>

            <button class="btn btn-primary" id="Reporte">Notificar WhatSapp</button>
            <button class="btn btn-primary">Notificar WhatSapp</button>
            <button class="btn btn-primary">Notificar WhatSapp</button>
            <button class="btn btn-primary">Notificar WhatSapp</button>
            <script>
            document.getElementById('ReporteEfectividad').addEventListener('click', function() {
                window.location.href = 'ReporteEfectividad2';
            });
            </script>

        </center>
        <!-- Main content -->
        <section class="content">





            <br><br><br>

            <!-- Default box -->

            <?php include_once "models/indicadores/AdminDash.php"; ?>


            <div class="card-body">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <div class="card card-primary">
                            <div class="card-header">
                                <h3 class="card-title">Cantidad de cuentas por Mora/Gestor C93</h3>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                                <table id="TblCartera" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>

                                            <th>EMPLEADO</th>
                                            <th>M1</th>
                                            <th>M2</th>
                                            <th>M3</th>
                                            <th>M4</th>
                                            <th>M5+</th>




                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php require_once "models/AsignacionDashC93.php"; ?>
                                    </tbody>
                                </table>


                            </div>
                            <!-- /.card-body -->
                        </div>

                    </div>



                    <div class="col-sm-6">
                        <div class="card card-primary">
                            <div class="card-header">
                                <h3 class="card-title">Cantidad de cuentas por Mora/Gestor C94</h3>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                                <table id="TblC93" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>

                                            <th>EMPLEADO</th>
                                            <th>M1</th>
                                            <th>M2</th>
                                            <th>M3</th>
                                            <th>M4</th>
                                            <th>M5+</th>




                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php require_once "models/AsignacionDashC94.php"; ?>

                                    </tbody>
                                </table>


                            </div>
                            <!-- /.card-body -->
                        </div>

                    </div>

                </div>






                <div class="row mb-2">
                    <div class="col-sm-12">
                        <div class="card card-primary">
                            <div class="card-header">
                                <h3 class="card-title">Monto asignado por Mora/Gestor C94</h3>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                                <table id="ARE94" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>

                                            <th>EMPLEADO</th>
                                            <th>M1</th>
                                            <th>M2</th>
                                            <th>M3</th>
                                            <th>M4</th>
                                            <th>M5+</th>
                                            <th>R1</th>
                                            <th>R2</th>
                                            <th>R3</th>
                                            <th>R4</th>
                                            <th>R5+</th>




                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php require_once "models/AsignacionDashC94Monto.php"; ?>
                                    </tbody>
                                </table>


                            </div>
                            <!-- /.card-body -->
                        </div>
                    </div>

                </div>




                <div class="row mb-2">
                    <div class="col-sm-12">
                        <div class="card card-primary">
                            <div class="card-header">
                                <h3 class="card-title">Monto asignado por Mora/Gestor C93</h3>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                                <table id="ARE93" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>

                                            <th>EMPLEADO</th>
                                            <th>M1</th>
                                            <th>M2</th>
                                            <th>M3</th>
                                            <th>M4</th>
                                            <th>M5+</th>

                                            <th>R1</th>
                                            <th>R2</th>
                                            <th>R3</th>
                                            <th>R4</th>
                                            <th>R5+</th>




                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php require_once "models/AsignacionDashC93Monto.php"; ?>
                                    </tbody>
                                </table>


                            </div>
                            <!-- /.card-body -->
                        </div>
                    </div>

                </div>


            </div>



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

<?php
include_once "partes/js_tables.php";
include_once "partes/js.php";

?>

</html>