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


            <div class="col-12 col-sm-12">
                <div class="card card-primary card-tabs">
                    <div class="card-header p-0 pt-1">
                        <ul class="nav nav-tabs" id="custom-tabs-one-tab" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="custom-tabs-one-home-tab" data-toggle="pill"
                                    href="#custom-tabs-one-home" role="tab" aria-controls="custom-tabs-one-home"
                                    aria-selected="true">DATOS GENERALES</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="custom-tabs-one-profile-tab" data-toggle="pill"
                                    href="#custom-tabs-one-profile" role="tab" aria-controls="custom-tabs-one-profile"
                                    aria-selected="false">DIRECCIÓN</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="custom-tabs-one-messages-tab" data-toggle="pill"
                                    href="#custom-tabs-one-messages" role="tab" aria-controls="custom-tabs-one-messages"
                                    aria-selected="false">REFERENCIAS</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="custom-tabs-one-messages-tab2" data-toggle="pill"
                                    href="#custom-tabs-one-messages2" role="tab"
                                    aria-controls="custom-tabs-one-messages2" aria-selected="false">DATOS EXTERNOS</a>
                            </li>

                        </ul>
                    </div>
                    <div class="card-body">
                        <div class="tab-content" id="custom-tabs-one-tabContent">
                            <div class="tab-pane fade show active" id="custom-tabs-one-home" role="tabpanel"
                                aria-labelledby="custom-tabs-one-home-tab">

                                <?php include_once "models/PerfilCliente.php"; ?>
                                <?php
                if (count($results) > 0) {
                  foreach ($results as $row) {

                    $c = $row['CUSTOMER_ID']
                ?>

                                <form action='what' method='post'>
                                    <div class="row">
                                        <div class="col-2">
                                            <!-- text input -->
                                            <div class="form-group">
                                                <label>CUSTOMER ID:</label>
                                                <input type="text" class="form-control"
                                                    value="<?php echo htmlspecialchars($row['CUSTOMER_ID']); ?>"
                                                    readonly>
                                            </div>
                                        </div>

                                        <div class="col-4">
                                            <!-- text input -->
                                            <div class="form-group">
                                                <label>NOMBRE DEL CLIENTE:</label>
                                                <input type="text" id="cli" name="cli" class="form-control"
                                                    value=" <?php echo htmlspecialchars($row['CLIENTE']); ?>" readonly>
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <!-- text input -->
                                            <div class="form-group">
                                                <label>IDENTIFICACIÓN:</label>
                                                <input type="text" class="form-control"
                                                    value=" <?php echo htmlspecialchars($row['CEDULA']); ?>" readonly>
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <!-- text input -->
                                            <div class="form-group">
                                                <label>CORREO ELECTRÓNICO:</label>
                                                <input type="text" class="form-control"
                                                    value=" <?php echo htmlspecialchars($row['EMAIL']); ?>" readonly>
                                            </div>
                                        </div>


                                        <div class="col-2">
                                            <!-- text input -->
                                            <div class="form-group">
                                                <label>CUENTA:</label>
                                                <input type="text" class="form-control"
                                                    value=" <?php echo htmlspecialchars($row['CUENTA']); ?>" readonly>
                                            </div>
                                        </div>

                                        <div class="col-2">
                                            <!-- text input -->
                                            <div class="form-group">
                                                <label>CATEGORIA:</label>
                                                <input type="text" class="form-control"
                                                    value=" <?php echo htmlspecialchars($row['CATEGORIA']); ?>"
                                                    readonly>
                                            </div>
                                        </div>

                                        <div class="col-2">
                                            <!-- text input -->
                                            <div class="form-group">
                                                <label>CICLO:</label>
                                                <input type="text" class="form-control"
                                                    value=" <?php echo htmlspecialchars($row['BILLCYCLE']); ?>"
                                                    readonly>
                                            </div>
                                        </div>

                                        <div class="col-2">
                                            <!-- text input -->
                                            <div class="form-group">
                                                <label>MORA:</label>
                                                <input type="text" class="form-control"
                                                    value=" <?php echo htmlspecialchars($row['MORA']); ?>" readonly>
                                            </div>
                                        </div>

                                        <div class="col-2">
                                            <!-- text input -->
                                            <div class="form-group">
                                                <label>SALDO PENDIENTE($):</label>
                                                <input type="text" id="saldo" name="saldo" class="form-control"
                                                    value=" <?php echo htmlspecialchars($row['SALDO']) - ($row['PR']); ?>"
                                                    readonly>
                                            </div>
                                        </div>

                                        <div class="col-2">
                                            <!-- text input -->
                                            <div class="form-group">
                                                <label>PAGO($):</label>
                                                <input type="text" id="PR" name="PR" class="form-control"
                                                    value=" <?php echo htmlspecialchars($row['PR']); ?>" readonly>
                                            </div>
                                        </div>

                                        <div class="col-2">
                                            <!-- text input -->
                                            <div class="form-group">
                                                <label>TELCONTACTO:</label>
                                                <input type="text" name="tel" id="tel" class="form-control"
                                                    value=" <?php echo htmlspecialchars($row['TELCONTACTO']); ?>"
                                                    readonly>
                                            </div>
                                        </div>


                                        <div class="col-2">
                                            <!-- text input -->
                                            <div class="form-group">
                                                <label>TELEF_1:</label>
                                                <input type="text" class="form-control"
                                                    value=" <?php echo htmlspecialchars($row['TELEF_1']); ?>" readonly>
                                            </div>
                                        </div>
                                        <div class="col-2">
                                            <!-- text input -->
                                            <div class="form-group">
                                                <label>TELEF_2:</label>
                                                <input type="text" class="form-control"
                                                    value=" <?php echo htmlspecialchars($row['TELEF_2']); ?>" readonly>
                                            </div>
                                        </div>



                                        <div class="col-2">
                                            <!-- text input -->
                                            <div class="form-group">
                                                <label> </label> </br>
                                                <a> <button class="btn btn-success">Notificar WhatSapp</button> </a>

                                            </div>
                                        </div>




                                </form>

                            </div>

                            <?php
                  }
                }
          ?>


                        </div>
                        <div class="tab-pane fade" id="custom-tabs-one-profile" role="tabpanel"
                            aria-labelledby="custom-tabs-one-profile-tab">
                            <?php
              if (count($results) > 0) {
                foreach ($results as $row) {
              ?>
                            <div class="row">
                                <div class="col-3">
                                    <!-- text input -->
                                    <div class="form-group">
                                        <label>DEPARTAMENTO:</label>
                                        <input type="text" class="form-control"
                                            value=" <?php echo htmlspecialchars($row['DEPARTAMENTO']); ?>" readonly>
                                    </div>
                                </div>
                                <div class="col-3">
                                    <!-- text input -->
                                    <div class="form-group">
                                        <label>MUNICIPIO:</label>
                                        <input type="text" class="form-control"
                                            value=" <?php echo htmlspecialchars($row['MUNICIPIO']); ?>" readonly>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <!-- text input -->
                                    <div class="form-group">
                                        <label>DIRECCION:</label>
                                        <input type="text" class="form-control"
                                            value=" <?php echo htmlspecialchars($row['DIRECCION']); ?>" readonly>
                                    </div>
                                </div>

                            </div>

                            <?php
                }
              }
              ?>
                        </div>
                        <div class="tab-pane fade" id="custom-tabs-one-messages" role="tabpanel"
                            aria-labelledby="custom-tabs-one-messages-tab">
                            <?php
              if (count($results) > 0) {
                foreach ($results as $row) {
              ?>
                            <form action="EditRef" method="post">
                                <div class="row">
                                    <div class="col-3">
                                        <div class="form-group">
                                            <label>NOMBRE REF 1:</label>
                                            <input type="text" class="form-control" id="ref1" name="ref1"
                                                value="<?php echo htmlspecialchars($row['NOMBRE_REF_1']); ?>">
                                            <input type="text" class="form-control" name="customer" id="customer"
                                                value="<?php echo htmlspecialchars($row['CUSTOMER_ID']); ?>" hidden
                                                readonly>
                                        </div>
                                    </div>
                                    <div class="col-3">
                                        <div class="form-group">
                                            <label>TELEF REF 1:</label>
                                            <input type="text" class="form-control" id="tel1" name="tel1"
                                                value="<?php echo htmlspecialchars($row['TELEF_REF_1']); ?>">
                                        </div>
                                    </div>
                                    <div class="col-3">
                                        <div class="form-group">
                                            <label>NOMBRE REF 2:</label>
                                            <input type="text" class="form-control" id="ref2" name="ref2"
                                                value="<?php echo htmlspecialchars($row['NOMBRE_REF_2']); ?>">
                                        </div>
                                    </div>
                                    <div class="col-3">
                                        <div class="form-group">
                                            <label>TELEF REF 2:</label>
                                            <input type="text" class="form-control" id="tel2" name="tel2"
                                                value="<?php echo htmlspecialchars($row['TELEF_REF_2']); ?>">
                                        </div>
                                    </div>
                                    <div class="col-3">
                                        <div class="form-group">
                                            <label>NOMBRE REF 3:</label>
                                            <input type="text" class="form-control" id="ref3" name="ref3"
                                                value="<?php echo htmlspecialchars($row['NOMBRE_REF_3']); ?>">
                                        </div>
                                    </div>
                                    <div class="col-3">
                                        <div class="form-group">
                                            <label>TELEF REF 3:</label>
                                            <input type="text" class="form-control" id="tel3" name="tel3"
                                                value="<?php echo htmlspecialchars($row['TELEF_REF_3']); ?>">
                                        </div>
                                    </div>
                                    <div class="col-3">
                                        <div class="form-group">
                                            <label> </label> <br>
                                            <button type="submit" class="btn btn-success">Guardar Referencias</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            <?php
                }
              }
              ?>


                        </div>




                        <div class="tab-pane fade" id="custom-tabs-one-messages2" role="tabpanel"
                            aria-labelledby="custom-tabs-one-messages-tab2">

                            <div class="row">



                                <div class="col-12">
                                    <table id="Tblexterna" class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>EMPRESA</th>
                                                <th>RAZON</th>
                                                <th>DIREC. EMPLEO</th>
                                                <th>TEL EMPLEO</th>
                                                <th>CIUDAD</th>
                                                <th>TEL</th>
                                                <th>MOVIL</th>
                                                <th>DIREC2</th>

                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?PHP include_once 'models/baseexterna.php'; ?>
                                        </tbody>
                                    </table>
                                </div>


                            </div>



                        </div>


                    </div>


                </div>
                <!-- /.card -->
            </div>
    </div>

    <?php
  if (count($results) > 0) {
    foreach ($results as $row) {
  ?>

    <form method="POST" action="EditNum" class="content">
        <div class="card card-warning">
            <div class="card-header">
                <h3 class="card-title">TELÉFONOS NUEVOS</h3>
            </div>
            <div class="card-body">

                <div class="row">

                    <div class="col-3">
                        <!-- text input -->
                        <div class="form-group">
                            <label>TELEFONO_NUEVO_1:</label>
                            <input id="num1" name="num1" type="text" class="form-control"
                                value=" <?php echo htmlspecialchars($row['TELEFONO_NUEVO_1']); ?>">

                            <input type="text" class="form-control" name="customer" id="customer"
                                value="<?php echo htmlspecialchars($row['CUSTOMER_ID']); ?>" hidden readonly>
                        </div>
                    </div>
                    <div class="col-3">
                        <!-- text input -->
                        <div class="form-group"> <label> TELEFONO_NUEVO_2:</label>
                            <input id="num2" name="num2" type="text" class="form-control"
                                value=" <?php echo htmlspecialchars($row['TELEFONO_NUEVO_2']); ?>">
                        </div>
                    </div>


                    <div class="col-3">
                        <!-- text input -->
                        <div class="form-group">
                            <label></label> </br>
                            <button type="submit" class="btn btn-success">Actualizar Teléfonos</button>
                        </div>
                    </div>

                </div>



            </div>


        </div>
    </form>

    <?php }
  }
  ?>





    <form method="POST" action="actividad" class="content">
        <div class="card card-warning">
            <div class="card-header">
                <h3 class="card-title">Nota Permanente</h3>
            </div>
            <div class="card-body">

                <div class="row">

                    <div class="col-12">
                        <!-- text input -->
                        <div class="form-group">

                            <textarea class="form-control" rows="3" name="actividad" id="actividad">   <?php
                                                                                          if (count($respuesta10) > 0) {
                                                                                            foreach ($respuesta10 as $row) {
                                                                                          ?><?php echo htmlspecialchars($row['COMENTARIO'] ?? '---'); ?> <?php
                                                                                                }
                                                                                              }
                                                                                                  ?></textarea>


                            <?php
              if (count($results) > 0) {
                foreach ($results as $row) {
              ?>
                            <input type="text" class="form-control" name="customer" id="customer"
                                value="<?php echo htmlspecialchars($row['CUSTOMER_ID']); ?>" hidden readonly>
                            <input type="text" class="form-control" name="use" id="use"
                                value="<?php echo $_SESSION['CodEmpleado']; ?>" hidden readonly>

                            <?php
                }
              }
              ?>
                        </div>
                    </div>

                </div>


                <div class="col-3">
                    <!-- text input -->
                    <div class="form-group">
                        <button type="submit" class="btn btn-success">Guardar Nota Permanente</button>
                    </div>
                </div>

            </div>


        </div>
    </form>








    <form method="POST" action="SaveGestion" class="content" onsubmit="return validarFormulario()">
        <div class="card card-warning">
            <div class="card-header">
                <h3 class="card-title">Registro de gestión</h3>
            </div>
            <div class="card-body">
                <?php
        if (count($results) > 0) {
          foreach ($results as $row) {
        ?>
                <div class="row">

                    <div class="col-12">
                        <!-- text input -->
                        <div class="form-group">
                            <label>GESTIÓN</label>
                            <textarea class="form-control" rows="3" name="Gestion" id="Gestion"
                                placeholder="Ingrese comentario"></textarea>
                            <input type="text" class="form-control" name="customer" id="customer"
                                value="<?php echo htmlspecialchars($row['CUSTOMER_ID']); ?>" hidden readonly>
                            <input type="text" class="form-control" name="use" id="use"
                                value="<?php echo $_SESSION['CodEmpleado']; ?>" hidden readonly>


                        </div>
                    </div>
                    <div class="col-3">
                        <!-- text input -->
                        <div class="form-group">
                            <label>PROGRAMACIÓN DE LA CUENTA:</label>
                            <input type="date" name="FCompromiso" id="FCompromiso" class="form-control">
                        </div>
                    </div>





                    <div class="col-3">
                        <!-- text input -->
                        <div class="form-group">
                            <label>TIPO DE GESTIÓN:</label>
                            <select class="custom-select form-control-border" id="nomen" name="nomen">
                                <option Value="">Elija una nomenclatura</option>
                                <option Value="Contactado">Contactado</option>
                                <option Value="No Contactado">No Contactado</option>
                            </select>
                        </div>
                    </div>


                    <div class="col-3">
                        <!-- text input -->
                        <div class="form-group">
                            <label>CODIGO DE RESULTADO:</label>
                            <select class="custom-select form-control-border" id="tcon" name="tcon">
                                <?php foreach ($respuesta as $row) : ?>
                                <option value="<?php echo $row['CodigoNomen']; ?>"><?php echo $row['DescNomen']; ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>


                    <div class="col-3">
                        <!-- text input -->
                        <div class="form-group">
                            <label>TIPO DE CONTACTO:</label>
                            <select class="custom-select form-control-border" id="tges" name="tges">
                                <?php foreach ($respuesta3 as $row) : ?>
                                <option value="<?php echo $row['CodTipoGestion']; ?>"><?php echo $row['TGestion']; ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="col-3">

                        <div class="form-group">
                            <label>CÓDIGO DE ACCIÓN:</label>
                            <select class="custom-select form-control-border" id="codes" name="codes">
                                <?php foreach ($respuesta12 as $row) : ?>
                                <option value="<?php echo $row['contador']; ?>"><?php echo $row['Codigo']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>


                    <div class="col-3">

                        <div class="form-group">
                            <label>RAZÓN DE MORA:</label>
                            <select class="custom-select form-control-border" id="rmora" name="rmora">
                                <?php foreach ($respuesta13 as $row) : ?>
                                <option value="<?php echo $row['contador']; ?>"><?php echo $row['Rmora']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>



                    <div class="col-3">

                        <div class="form-group">
                            <label>CONTRATO DE ONBASE:</label>
                            <select class="custom-select form-control-border" id="conbase" name="conbase">
                                <option value=""></option>
                                <option value="SI">SI</option>
                                <option value="NO">NO</option>
                            </select>
                        </div>
                    </div>


                    <div class="col-3">

                        <div class="form-group">
                            <label>REFERENCIA:</label>
                            <select class="custom-select form-control-border" id="referencia" name="referencia">
                                <option value=""></option>
                                <option value="SI">SI</option>
                                <option value="NO">NO</option>
                            </select>
                        </div>
                    </div>

                </div>


                <div class="col-3">
                    <!-- text input -->
                    <div class="form-group">
                        <button type="submit" class="btn btn-success">Guardar Gestión</button>
                    </div>
                </div>

            </div>

            <?php
          }
        }
  ?>
        </div>
    </form>













    <div class="card card-warning">
        <div class="card-header">
            <h3 class="card-title">Promesas de pago activas</h3>
        </div>
        <div class="card-body">

            <div class="row">

                <div class="col-12">
                    <table id="TblCartera3" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>DESC. GESTIÓN</th>
                                <th>FECHA GESTIÓN</th>
                                <th>USUARIO GESTIÓN</th>
                                <th>FECHA PROMESA</th>
                                <th>NOMENCLATURA</th>
                                <th>TIPO CONTACTO</th>


                            </tr>
                        </thead>
                        <tbody>
                            <?php require_once "models/HistorialGestiones.php"; ?>
                        </tbody>
                    </table>

                </div>

            </div>

        </div>
    </div>



    <div class="card card-warning">
        <div class="card-header">
            <h3 class="card-title">Historial de gestiones</h3>
        </div>
        <div class="card-body">

            <div class="row">

                <div class="col-12">
                    <table id="TblCartera4" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>CUSTOMER</th>
                                <th>DES. GESTIÓN</th>
                                <th>FECH. GESTIÓN</th>
                                <th>USUARIO</th>
                                <th>FECH. COMPROMISO</th>


                            </tr>
                        </thead>
                        <tbody>
                            <?php require_once "models/gestioneshistorico.php"; ?>
                        </tbody>
                    </table>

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

    <!-- jQuery -->

    <script>
    $(function() {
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

</html>