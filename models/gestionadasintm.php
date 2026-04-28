<?php
try {
require_once "config/config.php";
require_once "views/partes/js_tables.php";
require_once "models/UserPermisos.php";


    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($p == 1) {
      $query = "SELECT DISTINCT A.*
      FROM carterainternamovil A, gestionesintm G, CARTERAMOVIL P
      where A.customer = TRIM(G.customer)
      AND A.customer = P.customer
      AND G.Nomenclatura = 'Contactado'";
      $stmt = $dbh->query($query);
      $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
        foreach ($results as $row) {
          echo "<tr>
                  <td>{$row['contrato']}</td>
                  <td>{$row['customer']}</td>
                  <td>{$row['cliente']}</td>
                  <td>{$row['mora']}</td>
                  <td>{$row['ciclo']}</td>
                  <td>{$row['saldo']}</td>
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
    else
    {
      $query = "SELECT DISTINCT A.*
      FROM carterainternamovil A, gestionesintm G, CARTERAMOVIL P
      where A.customer = TRIM(G.customer)
      AND A.customer = P.customer
      AND G.Nomenclatura = 'Contactado'
    AND P.CodigoEmpleado = '" . $u . "'";
    $stmt = $dbh->query($query);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
  
      foreach ($results as $row) {
        echo "<tr>
        <td>{$row['contrato']}</td>
                  <td>{$row['customer']}</td>
                  <td>{$row['cliente']}</td>
                  <td>{$row['mora']}</td>
                  <td>{$row['ciclo']}</td>
                  <td>{$row['saldo']}</td>
                <td>                 
                <div class'btn-group'>
                    <button type='button' class='btn btn-success'>Action</button>
                    <button type='button' class='btn btn-success dropdown-toggle' data-toggle='dropdown'>
                      <span class='sr-only'>Toggle Dropdown</span>
                    </button>
                    <div class='dropdown-menu' role='menu'>
                      <a class='dropdown-item' href='reviewintm?id={$row['customer']}'>Gestionar</a>
                      
                      <div class='dropdown-divider'></div>
              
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
