

<?php include_once "views/partes/head.php" ;
include_once "views/partes/js_tables.php";
?> 

<div class="modal fade" id="modal-default2">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Historial de Gestiones</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>


            <div class="modal-body">

                      <div class="row">
                    <div class="col-sm-6">
                   

                    <table id="TblCartera3" class="table table-bordered table-striped">
                  <thead>
                  <tr>
                    <th>CODIGO DE EMPLEADO</th>
                    <th>NOMBRE DE EMPLEADO</th>
                    <th>PERFIL</th>
                    <th>ESTADO</th>
                  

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
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal -->


      <script>
  $(document).ready(function() {
    $('a[data-toggle="modal"]').on('click', function() {
      var id = $(this).data('id');
      $('#Cempleado').val(id); 
    });
  });
</script>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
