<script src="views/plugins/jquery/jquery.min.js"></script>
<script src="views/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="views/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="views/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="views/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="views/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="views/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="views/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
<script src="views/plugins/jszip/jszip.min.js"></script>
<script src="views/plugins/pdfmake/pdfmake.min.js"></script>
<script src="views/plugins/pdfmake/vfs_fonts.js"></script>
<script src="views/plugins/datatables-buttons/js/buttons.html5.min.js"></script>
<script src="views/plugins/datatables-buttons/js/buttons.print.min.js"></script>
<script src="views/plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
<script src="views/js/adminlte.min.js"></script>
<script src="views/js/demo.js"></script>
<script src="views/plugins/bootstrap-switch/js/bootstrap-switch.min.js"></script>

<script>
  $(function () {
    $("#TblCartera").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,
      "buttons": ["copy", "csv", "excel", "pdf"]
    }).buttons().container().appendTo('#TblCartera_wrapper .col-md-6:eq(0)');
    $('#example2').DataTable({
      "paging": true,
      "lengthChange": false,
      "searching": false,
      "ordering": true,
      "info": true,
      "autoWidth": false,
      "responsive": true,
    });
  });
</script>


<script>
  $(function () {
    $("#TblC93").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,
      "buttons": ["copy", "csv", "excel", "pdf"]
    }).buttons().container().appendTo('#TblC93_wrapper .col-md-6:eq(0)');
    $('#example2').DataTable({
      "paging": true,
      "lengthChange": false,
      "searching": false,
      "ordering": true,
      "info": true,
      "autoWidth": false,
      "responsive": true,
    });
  });
</script>



<script>
  $(function () {
    var table = $("#TblCartera2").DataTable({
      "responsive": true,
      "autoWidth": true,
      "lengthChange": false, 
      "pageLength": 10
    }).buttons().container().appendTo('#TblCartera2_wrapper .col-md-6:eq(0)');
    
    table.columns.adjust().responsive.recalc(); // Ajustar columnas y recalcular responsividad
    
    var table2 = $('#example2').DataTable({
      "paging": true,
      "lengthChange": false,
      "searching": false,
      "ordering": true,
      "info": true,
      "autoWidth": true,
      "pageLength": 10,
      "responsive": true,
    });
    
    table2.columns.adjust().responsive.recalc(); // Ajustar columnas y recalcular responsividad
  });
</script>



<script>
  $(function () {
    var table = $("#tblgestion").DataTable({
      "responsive": true,
      "autoWidth": true,
      "lengthChange": false, 
      "pageLength": 10
    }).buttons().container().appendTo('#tblgestion_wrapper .col-md-6:eq(0)');
    
    table.columns.adjust().responsive.recalc(); // Ajustar columnas y recalcular responsividad
    
    var table2 = $('#example2').DataTable({
      "paging": true,
      "lengthChange": false,
      "searching": false,
      "ordering": true,
      "info": true,
      "autoWidth": true,
      "pageLength": 10,
      "responsive": true,
    });
    
    table2.columns.adjust().responsive.recalc(); // Ajustar columnas y recalcular responsividad
  });
</script>




<script>
  $(function () {
    var table = $("#tbnlaccion").DataTable({
      "responsive": true,
      "autoWidth": true,
      "lengthChange": false, 
      "pageLength": 10
    }).buttons().container().appendTo('#tbnlaccion_wrapper .col-md-6:eq(0)');
    
    table.columns.adjust().responsive.recalc(); // Ajustar columnas y recalcular responsividad
    
    var table2 = $('#example2').DataTable({
      "paging": true,
      "lengthChange": false,
      "searching": false,
      "ordering": true,
      "info": true,
      "autoWidth": true,
      "pageLength": 10,
      "responsive": true,
    });
    
    table2.columns.adjust().responsive.recalc(); // Ajustar columnas y recalcular responsividad
  });
</script>



<script>
  $(function () {
    var table = $("#tblrazon").DataTable({
      "responsive": true,
      "autoWidth": true,
      "lengthChange": false, 
      "pageLength": 10
    }).buttons().container().appendTo('#tblrazon_wrapper .col-md-6:eq(0)');
    
    table.columns.adjust().responsive.recalc(); // Ajustar columnas y recalcular responsividad
    
    var table2 = $('#example2').DataTable({
      "paging": true,
      "lengthChange": false,
      "searching": false,
      "ordering": true,
      "info": true,
      "autoWidth": true,
      "pageLength": 10,
      "responsive": true,
    });
    
    table2.columns.adjust().responsive.recalc(); // Ajustar columnas y recalcular responsividad
  });
</script>



<script>
  $(function () {
    $("#TblCartera3").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false
    }).buttons().container().appendTo('#TblCartera3_wrapper .col-md-6:eq(0)');
    $('#example2').DataTable({
      "paging": true,
      "lengthChange": false,
      "searching": false,
      "ordering": true,
      "info": true,
      "autoWidth": true,
      "responsive": true,
    });
  });
</script>

<script>
  $(function () {
    $("#TblCartera4").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false
    }).buttons().container().appendTo('#TblCartera3_wrapper .col-md-6:eq(0)');
    $('#example2').DataTable({
      "paging": true,
      "lengthChange": false,
      "searching": false,
      "ordering": true,
      "info": true,
      "autoWidth": true,
      "responsive": true,
    });
  });
</script>




<script>
  $(function () {
    $("#Tblrecuges").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,
      "buttons": ["excel"]
    }).buttons().container().appendTo('#Tblrecuges_wrapper .col-md-6:eq(0)');
    $('#example2').DataTable({
      "paging": true,
      "lengthChange": false,
      "searching": false,
      "ordering": true,
      "info": true,
      "autoWidth": true,
      "responsive": true,
    });
  });
</script>



<script>
  $(function () {
    $("#Tblrecumor").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,
      "buttons": ["excel"]
    }).buttons().container().appendTo('#Tblrecumor_wrapper .col-md-6:eq(0)');
    $('#example2').DataTable({
      "paging": true,
      "lengthChange": false,
      "searching": false,
      "ordering": true,
      "info": true,
      "autoWidth": true,
      "responsive": true,
    });
  });
</script>


<script>
  $(function () {
    $("#Tblrecuciclo").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,
      "buttons": ["excel"]
    }).buttons().container().appendTo('#Tblrecuciclo_wrapper .col-md-6:eq(0)');
    $('#example2').DataTable({
      "paging": true,
      "lengthChange": false,
      "searching": false,
      "ordering": true,
      "info": true,
      "autoWidth": true,
      "responsive": true,
    });
  });
</script>

<script>
  $(function () {
    $("#Tbluser").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,
      "buttons": ["excel"]
    }).buttons().container().appendTo('#Tbluser_wrapper .col-md-6:eq(0)');
    $('#example2').DataTable({
      "paging": true,
      "lengthChange": false,
      "searching": false,
      "ordering": true,
      "info": true,
      "autoWidth": true,
      "responsive": true,
    });
  });
</script>


<script>
  $(function () {
    $("#Tblexterna").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,
      "buttons": ["excel"]
    }).buttons().container().appendTo('#Tblexterna_wrapper .col-md-6:eq(0)');
    $('#example2').DataTable({
      "paging": true,
      "lengthChange": false,
      "searching": false,
      "ordering": true,
      "info": true,
      "autoWidth": true,
      "responsive": true,
    });
  });
</script>





<script>
  $(function () {
    $("#ARE93").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,
      "buttons": ["copy", "csv", "excel", "pdf"]
    }).buttons().container().appendTo('#ARE93_wrapper .col-md-6:eq(0)');
    $('#example2').DataTable({
      "paging": true,
      "lengthChange": false,
      "searching": false,
      "ordering": true,
      "info": true,
      "autoWidth": false,
      "responsive": true,
    });
  });
</script>

<script>
  $(function () {
    $("#ARE94").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,
      "buttons": ["copy", "csv", "excel", "pdf"]
    }).buttons().container().appendTo('#ARE94_wrapper .col-md-6:eq(0)');
    $('#example2').DataTable({
      "paging": true,
      "lengthChange": false,
      "searching": false,
      "ordering": true,
      "info": true,
      "autoWidth": false,
      "responsive": true,
    });
  });
</script>