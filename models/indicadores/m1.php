
<!-- MORA 1 -->
<section> <div class="row">
    
    <div class="col-lg-3 col-6">
    
      <!-- small box -->
      <div class="small-box bg-success">
      <?php 
      require_once "models/Xusuario.php";
              if (count($result6) > 0) {
                foreach ($result6 as $row) {
          ?>
      <div class="inner">

          <h3><?php echo htmlspecialchars($row['SALDOTOTAL']);?></h3>
       
          
          <p>Saldo total Asignado</p>
        </div>

        
        <div class="icon">
          <i class="ion ion-bag"></i>
        </div>
        
      </div>
 
    </div>

 
    <!-- ./col -->
    <div class="col-lg-3 col-6">
      <!-- small box -->
      <div class="small-box bg-success">
        <div class="inner">
          <h3><?php echo htmlspecialchars($row['CANTIDAD']);?><sup style="font-size: 20px"></sup></h3>

          <p>Total cuentas asignadas</p>
        </div>
        <div class="icon">
          <i class="ion ion-stats-bars"></i>
        </div>
       
      </div>
    </div>
    <?php 
                }
              } 
          ?>
    <!-- ./col -->

    <?php 
      require_once "models/Xusuario.php";
              if (count($result62) > 0) {
                foreach ($result62 as $row) {
          ?>
    <div class="col-lg-3 col-6">
      <!-- small box -->
      <div class="small-box bg-warning">
        <div class="inner">
          <h3><?php echo htmlspecialchars($row['PAGO']);?></h3>

          <p>Monto Recuperado </p>
        </div>
        <div class="icon">
          <i class="ion ion-person-add"></i>
        </div>
       
      </div>
    </div>
    <!-- ./col -->
    <div class="col-lg-3 col-6">
      <!-- small box -->
      <div class="small-box bg-info">
        <div class="inner">
          <h3><?php echo htmlspecialchars($row['CANTIDAD2']);?></h3>

          <p>Cuentas Recuperadas</p>
        </div>
        <div class="icon">
          <i class="ion ion-pie-graph"></i>
        </div>
    
      </div>
    </div>
    <?php 
                }
              } 
          ?>
    <!-- ./col -->
  </div>

</section>






<!-- MORA 4+ -->
<section> <div class="row">
    
    <div class="col-lg-3 col-6">
    
      <!-- small box -->
      <div class="small-box bg-success">
      <?php 
      require_once "models/M4+indicadores.php";
              if (count($result6) > 0) {
                foreach ($result6 as $row) {
          ?>
      <div class="inner">

          <h3><?php echo htmlspecialchars($row['SALDOO']);?></h3>
       
          
          <p>Saldo Asignado M4+</p>
        </div>

        
        <div class="icon">
          <i class="ion ion-bag"></i>
        </div>
        
      </div>
 
    </div>

 
    <!-- ./col -->
    <div class="col-lg-3 col-6">
      <!-- small box -->
      <div class="small-box bg-success">
        <div class="inner">
          <h3><?php echo htmlspecialchars($row['CANT']);?><sup style="font-size: 20px"></sup></h3>

          <p>Total cuentas asignadas</p>
        </div>
        <div class="icon">
          <i class="ion ion-stats-bars"></i>
        </div>
       
      </div>
    </div>
    <?php 
                }
              } 
          ?>
    <!-- ./col -->

    <?php 
      require_once "models/Xusuario.php";
              if (count($result6) > 0) {
                foreach ($result6 as $row) {
          ?>
    <div class="col-lg-3 col-6">
      <!-- small box -->
      <div class="small-box bg-warning">
        <div class="inner">
          <h3><?php echo htmlspecialchars($row['RECUDIARIA']);?></h3>

          <p>Recuperación Diaria </p>
        </div>
        <div class="icon">
          <i class="ion ion-person-add"></i>
        </div>
       
      </div>
    </div>
    <!-- ./col -->
    <div class="col-lg-3 col-6">
      <!-- small box -->
      <div class="small-box bg-info">
        <div class="inner">
          <h3><?php echo htmlspecialchars($row['BILLCYCLE']);?></h3>

          <p>CICLO</p>
        </div>
        <div class="icon">
          <i class="ion ion-pie-graph"></i>
        </div>
    
      </div>
    </div>
    <?php 
                }
              } 
          ?>
    <!-- ./col -->
  </div>

</section>