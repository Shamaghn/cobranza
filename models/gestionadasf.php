<?php
try {
require_once "config/config.php";
require_once "views/partes/js_tables.php";
require_once "models/UserPermisos.php";


    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($p == 1) {
      $query = "SELECT DISTINCT A.*
      FROM carterainternafija A, gestionesintf G, CARTERAFIJA P
      where A.contrato = TRIM(G.contrato)
      AND A.contrato = P.contrato
      AND G.Nomenclatura = 'Contactado'";
      $stmt = $dbh->query($query);
      $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
        foreach ($results as $row) {
          echo "<tr>
          <td>{$row['contrato']}</td>
          <td>{$row['cliente']}</td>
          <td>{$row['tecnologia']}</td>
          <td>{$row['saldo']}</td>
          <td>{$row['mora']}</td>
                  <td>                 
                  <div class'btn-group'>
                      <button type='button' class='btn btn-success'>Action</button>
                      <button type='button' class='btn btn-success dropdown-toggle' data-toggle='dropdown'>
                        <span class='sr-only'>Toggle Dropdown</span>
                      </button>
                      <div class='dropdown-menu' role='menu'>
                        <a class='dropdown-item' href='reviewintf?id={$row['contrato']}'>Gestionar</a>

           
                   
       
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
      FROM carterainternafija A, gestionesintf G, CARTERAFIJA P
      where A.contrato = TRIM(G.contrato)
      AND A.contrato = P.contrato
    AND G.Nomenclatura = 'Contactado'
    AND P.CodigoEmpleado = '" . $u . "'";
    $stmt = $dbh->query($query);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
  
      foreach ($results as $row) {
        echo "<tr>
                <td>{$row['contrato']}</td>
                <td>{$row['cliente']}</td>
                <td>{$row['tecnologia']}</td>
                <td>{$row['saldo']}</td>
                <td>{$row['mora']}</td>
                <td>                 
                <div class'btn-group'>
                    <button type='button' class='btn btn-success'>Action</button>
                    <button type='button' class='btn btn-success dropdown-toggle' data-toggle='dropdown'>
                      <span class='sr-only'>Toggle Dropdown</span>
                    </button>
                    <div class='dropdown-menu' role='menu'>
                    <a class='dropdown-item' href='reviewintf?id={$row['contrato']}'>Gestionar</a>
                      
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
