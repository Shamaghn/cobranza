<?php
require_once "config/config.php";
require_once "models/UserPermisos.php";

try {
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $query = "SELECT 
                  A.BILLCYCLE AS CICLO,
                  COUNT(A.CUSTOMER_ID) AS TOTAL
              FROM 
                  MORASM M
              INNER JOIN 
                  asignacionmovil A ON M.CUSTOMER_ID = A.CUSTOMER_ID
              GROUP BY  
                  A.BILLCYCLE";
                  
    $stmt = $dbh->query($query);
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Formatea los datos para pasarlos a JavaScript
    $data = [];
    foreach ($result as $row) {
        $data[] = [
            'ciclo' => $row['CICLO'],
            'total' => (int)$row['TOTAL']
        ];
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>










<div class="row mb-2">
            <div class="col-sm-12">

        
            <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title">% signación por ciclo</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
              <script src="views/js/index.js"></script>
<script src="views/js/percent.js"></script>
<script src="views/js/Animated.js"></script>
<div id="chartdiv"></div>

  
<?php include_once "models/indicadores/graficas.php"; 

?>

<style>

body {
  font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol";
}

#chartdiv {
  width: 500%;
  height: 237px;
}
</style>
<div id="chartdiv"></div>


<script>
// Código para el gráfico amCharts

// Crear raíz y gráfico
var root = am5.Root.new("chartdiv");

root.setThemes([
  am5themes_Animated.new(root)
]);

var chart = root.container.children.push(
  am5percent.PieChart.new(root, {
    layout: root.verticalLayout
  })
);

// Definir datos desde PHP
var data = <?php echo json_encode($data); ?>;

// Crear series
var series = chart.series.push(
  am5percent.PieSeries.new(root, {
    name: "Series",
    valueField: "total",
    categoryField: "ciclo"
  })
);
series.data.setAll(data);

// Agregar leyenda
var legend = chart.children.push(am5.Legend.new(root, {
  centerX: am5.percent(50),
  x: am5.percent(50),
  layout: root.horizontalLayout
}));

legend.data.setAll(series.dataItems);
</script>




              </div>
            </div>
            </div>
            </div>