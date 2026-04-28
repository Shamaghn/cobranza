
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
            <h1> EDITAR PERFIL DE GESTORES</h1>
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
                <h3 class="card-title">Editar perfil</h3>
              </div>
              <div class="card-body">
                
              <form method="POST" action="editarperfil2" class="content" onsubmit="return validarFormulario()" >
              <div class="row">
              <?php include_once "models/recuperareditarperfil.php"; ?>
                 <?php 
                    if (count($results2) > 0) {
                      foreach ($results2 as $row) {

                ?>
                    <div class="col-4">
                      <!-- text input -->
                      <div class="form-group">
                        <label>CODIGO DE EMPLEADO:</label>
                        <input type="text" name="Cempleado"  id="Cempleado" value="<?php echo($row['CodigoEmpleado']);?>"  class="form-control" readonly>
                      </div>
                    </div> 
                    <div class="col-4">
                      <!-- text input -->
                      <div class="form-group">
                        <label>NOMBRE DE EMPLEADO:</label>
                        <input type="text" name="nempleado"   id="nempleado" value="<?php echo($row['NombreCompleto']);?>" class="form-control" readonly>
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
              
                    <?php 
                      }
                    } 
                ?>
                  


                  <div class="col-3">
                      <!-- text input -->
                      <div class="form-group">

                        <div class="card card-secondary">
              <div class="card-header">
                <h3 class="card-title">Permisos para gestionar</h3>
              </div>


          
                 
              <div class="card-body">

                      <div class="form-group">
                        <div class="form-check">
                          <input class="form-check-input" value="1" type="checkbox" name="mora1">
                          <label class="form-check-label">Mora 1</label>
                        </div>
                        <div class="form-check">
                          <input class="form-check-input" value="1" type="checkbox" name="mora2">
                          <label class="form-check-label">Mora 2</label>
                        </div>
                        <div class="form-check">
                          <input class="form-check-input" value="1" type="checkbox" name="mora3">
                          <label class="form-check-label">Mora 3</label>
                        </div>
                        <div class="form-check">
                          <input class="form-check-input" value="1" type="checkbox" name="mora4">
                          <label class="form-check-label">Mora 4</label>
                        </div>
                        <div class="form-check">
                          <input class="form-check-input" value="1" type="checkbox" name="mora5">
                          <label class="form-check-label">Mora 5+</label>
                        </div>

                        
                         <div class="form-check">
                          <input class="form-check-input" value="1" type="checkbox" name="inter">
                          <label class="form-check-label">Cartera Interna</label>
                        </div>
                  
                      
                      </div>
             
              </div>


              
            </div>


                      </div>
                    </div> 


                    <div class="col-3">
                      <!-- text input -->
                      <div class="form-group">

                        <div class="card card-secondary">
              <div class="card-header">
                <h3 class="card-title">Permisos para gestionar</h3>
              </div>


          
                 
              <div class="card-body">

                      <div class="form-group">
                        

                        
                         <div class="form-check">
                          <input class="form-check-input" value="1" type="checkbox" name="inter">
                          <label class="form-check-label">Cartera Interna Móvil</label>
                          
                        </div>
                     
                        <div class="form-check">
                          <input class="form-check-input" value="1" type="checkbox" name="inter">
                          <label class="form-check-label">Cartera Interna Fija</label>
                          
                        </div>
                      
                      </div>
             
              </div>


              
            </div>


                      </div>
                    </div> 

<!--- CICLOS -->

  <div class="col-3">
                      <!-- text input -->
                      <div class="form-group">

                        <div class="card card-secondary">
              <div class="card-header">
                <h3 class="card-title">Permisos para ciclo</h3>
              </div>


          
                 
              <div class="card-body">

                      <div class="form-group">
                        <div class="form-check">
                          <input class="form-check-input" value="1" type="checkbox" name="ciclo93">
                          <label class="form-check-label">Ciclo 93</label>
                        </div>
                        <div class="form-check">
                          <input class="form-check-input" value="1" type="checkbox" name="ciclo94">
                          <label class="form-check-label">Ciclo 94</label>
                        </div>


                        <div class="form-check">
                          <input class="form-check-input" value="1" type="checkbox" name="ciclo46">
                          <label class="form-check-label">Ciclo 46</label>
                        </div>
                        
                         <div class="form-check">
                          <input class="form-check-input" value="1" type="checkbox" name="ciclo48">
                          <label class="form-check-label">Ciclo 48</label>
                        </div>
                  
                      
                      </div>
             
              </div>


              
            </div>


                      </div>
                    </div> 

<!-- fin ciclos-->

                

                    <div class="col-12">
                      <!-- text input -->
                      <div class="form-group">
           
                      <button type="submit" id="btnGuardar" class="btn btn-success">Editar Perfil</button>
                      </div>
                    </div> 
             
                  
                    </div> 
              </form>
              </div>
            </div>
        </div>
    </section>



    <script>
    function validarFormulario() {
        var estado = document.getElementById("estado").value;

        if (estado === "") {
            // Muestra una alerta si el campo "estado" no ha sido seleccionado
            Swal.fire({
                title: "Error!",
                text: "Por favor selecciona el estado del usuario.",
                icon: "error"
            });
            return false; // Evita que el formulario se envíe
        }

        return true; // Permite que el formulario se envíe si el campo "estado" está seleccionado
    }
</script>

    
    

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
                    <th>MORA 1</th>
                    <th>MORA 2</th>
                    <th>MORA 3</th>
                    <th>MORA 4</th>
                    <th>MORA 5</th>
                    <th>ESTADO</th>
                    <th>ACCIONES</th>

                  </tr>
                  </thead>
                  <tbody>
                  <?php require_once "models/PerfilGestores.php"; ?>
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
 
    $(document).ready(function() {

      Swal.fire({
  title: "ERROR!",
  text: "Validar campo código de empleado.",
  icon: "error"
});
        });
        return false;
    }

    if (nempleado === "") {
      $(document).ready(function() {

Swal.fire({
title: "ERROR!",
text: "Validar campo nombre de empleado.",
icon: "error"
});
  });
  return false;
}
    
    return true;
}
</script>




<script>
  $(function () {
    //Initialize Select2 Elements
    $('.select2').select2()

    //Initialize Select2 Elements
    $('.select2bs4').select2({
      theme: 'bootstrap4'
    })

    //Datemask dd/mm/yyyy
    $('#datemask').inputmask('dd/mm/yyyy', { 'placeholder': 'dd/mm/yyyy' })
    //Datemask2 mm/dd/yyyy
    $('#datemask2').inputmask('mm/dd/yyyy', { 'placeholder': 'mm/dd/yyyy' })
    //Money Euro
    $('[data-mask]').inputmask()

    //Date picker
    $('#reservationdate').datetimepicker({
        format: 'L'
    });

    //Date and time picker
    $('#reservationdatetime').datetimepicker({ icons: { time: 'far fa-clock' } });

    //Date range picker
    $('#reservation').daterangepicker()
    //Date range picker with time picker
    $('#reservationtime').daterangepicker({
      timePicker: true,
      timePickerIncrement: 30,
      locale: {
        format: 'MM/DD/YYYY hh:mm A'
      }
    })
    //Date range as a button
    $('#daterange-btn').daterangepicker(
      {
        ranges   : {
          'Today'       : [moment(), moment()],
          'Yesterday'   : [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
          'Last 7 Days' : [moment().subtract(6, 'days'), moment()],
          'Last 30 Days': [moment().subtract(29, 'days'), moment()],
          'This Month'  : [moment().startOf('month'), moment().endOf('month')],
          'Last Month'  : [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
        },
        startDate: moment().subtract(29, 'days'),
        endDate  : moment()
      },
      function (start, end) {
        $('#reportrange span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'))
      }
    )

    //Timepicker
    $('#timepicker').datetimepicker({
      format: 'LT'
    })

    //Bootstrap Duallistbox
    $('.duallistbox').bootstrapDualListbox()

    //Colorpicker
    $('.my-colorpicker1').colorpicker()
    //color picker with addon
    $('.my-colorpicker2').colorpicker()

    $('.my-colorpicker2').on('colorpickerChange', function(event) {
      $('.my-colorpicker2 .fa-square').css('color', event.color.toString());
    })

    $("input[data-bootstrap-switch]").each(function(){
      $(this).bootstrapSwitch('state', $(this).prop('checked'));
    })

  })
  // BS-Stepper Init
  document.addEventListener('DOMContentLoaded', function () {
    window.stepper = new Stepper(document.querySelector('.bs-stepper'))
  })

  // DropzoneJS Demo Code Start
  Dropzone.autoDiscover = false

  // Get the template HTML and remove it from the doumenthe template HTML and remove it from the doument
  var previewNode = document.querySelector("#template")
  previewNode.id = ""
  var previewTemplate = previewNode.parentNode.innerHTML
  previewNode.parentNode.removeChild(previewNode)

  var myDropzone = new Dropzone(document.body, { // Make the whole body a dropzone
    url: "/target-url", // Set the url
    thumbnailWidth: 80,
    thumbnailHeight: 80,
    parallelUploads: 20,
    previewTemplate: previewTemplate,
    autoQueue: false, // Make sure the files aren't queued until manually added
    previewsContainer: "#previews", // Define the container to display the previews
    clickable: ".fileinput-button" // Define the element that should be used as click trigger to select files.
  })

  myDropzone.on("addedfile", function(file) {
    // Hookup the start button
    file.previewElement.querySelector(".start").onclick = function() { myDropzone.enqueueFile(file) }
  })

  // Update the total progress bar
  myDropzone.on("totaluploadprogress", function(progress) {
    document.querySelector("#total-progress .progress-bar").style.width = progress + "%"
  })

  myDropzone.on("sending", function(file) {
    // Show the total progress bar when upload starts
    document.querySelector("#total-progress").style.opacity = "1"
    // And disable the start button
    file.previewElement.querySelector(".start").setAttribute("disabled", "disabled")
  })

  // Hide the total progress bar when nothing's uploading anymore
  myDropzone.on("queuecomplete", function(progress) {
    document.querySelector("#total-progress").style.opacity = "0"
  })

  // Setup the buttons for all transfers
  // The "add files" button doesn't need to be setup because the config
  // `clickable` has already been specified.
  document.querySelector("#actions .start").onclick = function() {
    myDropzone.enqueueFiles(myDropzone.getFilesWithStatus(Dropzone.ADDED))
  }
  document.querySelector("#actions .cancel").onclick = function() {
    myDropzone.removeAllFiles(true)
  }
  // DropzoneJS Demo Code End
</script>



</html>
