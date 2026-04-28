<?php
try {
require_once "config/config.php";
require_once "views/partes/js_tables.php";
require_once "models/UserPermisos.php";


    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
if ($p == 1) {
  $query = "SELECT DISTINCT A.contrato, A.customer, A.cliente,
  MAX(A.mora) mor, A.ciclo, FORMAT(sum(A.saldo),2) sal
  FROM carterainternamovil A, Gestiones G, CARTERAMOVIL P
  where A.customer = TRIM(G.CUSTOMER)
  AND G.Nomenclatura = 'No Contactado'
  AND A.customer = P.customer
  GROUP BY A.contrato, A.customer, A.cliente, A.ciclo";
  $stmt = $dbh->query($query);
  $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($results as $row) {
      echo "<tr>
              <td>{$row['contrato']}</td>
              <td>{$row['customer']}</td>
              <td>{$row['cliente']}</td>
              <td>{$row['mor']}</td>
              <td>{$row['ciclo']}</td>
              <td>{$row['sal']}</td>
              <td>                 
              <div class'btn-group'>
                  <button type='button' class='btn btn-success'>Action</button>
                  <button type='button' class='btn btn-success dropdown-toggle' data-toggle='dropdown'>
                    <span class='sr-only'>Toggle Dropdown</span>
                  </button>
                  <div class='dropdown-menu' role='menu'>
                    <a class='dropdown-item' href='reviewintm?id={$row['customer']}'>Gestionar</a>
                    
                  </div>
                </div>

              </a> </td>

            </tr>";
  }

  echo "</table>";


}
else {
  $query = "SELECT SELECT DISTINCT A.contrato, A.customer, A.cliente,
  MAX(A.mora) mor, A.ciclo, FORMAT(sum(A.saldo),2) sal
  FROM carterainternamovil A, Gestiones G, CARTERAMOVIL P
  where A.customer = TRIM(G.CUSTOMER)
  AND G.Nomenclatura = 'No Contactado'
  AND A.customer = P.customer
  AND P.CodigoEmpleado = '" . $u . "'
  GROUP BY A.contrato, A.customer, A.cliente, A.ciclo ";
  $stmt = $dbh->query($query);
  $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($results as $row) {
      echo "<tr>
      <td>{$row['contrato']}</td>
      <td>{$row['customer']}</td>
      <td>{$row['cliente']}</td>
      <td>{$row['mor']}</td>
      <td>{$row['ciclo']}</td>
      <td>{$row['sal']}</td>
              <td>                 
              <div class'btn-group'>
                  <button type='button' class='btn btn-success'>Action</button>
                  <button type='button' class='btn btn-success dropdown-toggle' data-toggle='dropdown'>
                    <span class='sr-only'>Toggle Dropdown</span>
                  </button>
                  <div class='dropdown-menu' role='menu'>
                    <a class='dropdown-item' href='reviewintm?id={$row['customer']}'>Gestionar</a>
                    
                  </div>
                </div>

              </a> </td>

            </tr>";
  }

  echo "</table>";
}
   
} catch (PDOException $e) {
    // Manejar cualquier excepción durante la conexión o consulta
    echo "Error: " . $e->getMessage();
}
?>
