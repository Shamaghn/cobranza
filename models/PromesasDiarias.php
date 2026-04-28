<?php
try {
require_once "config/config.php";
require_once "views/partes/js_tables.php";
require_once "models/UserPermisos.php";

    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
if ($p == 1) {
  $query = "SELECT G.* FROM Gestiones G, MORAS M
  WHERE TRIM(G.Customer) = M.CUSTOMER_ID
  AND G.FechaCompromiso -  CURDATE() = 0";
  $stmt = $dbh->query($query);
  $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($results as $row) {
      echo "<tr>
              <td>{$row['Customer']}</td>
              <td>{$row['DesGestion']}</td>
              <td>{$row['FechaGestion']}</td>
              <td>{$row['UserGestion']}</td>
              <td>{$row['FechaCompromiso']}</td>      
              <td>                 
                <div class'btn-group'>
                    <button type='button' class='btn btn-success'>Action</button>
                    <button type='button' class='btn btn-success dropdown-toggle' data-toggle='dropdown'>
                      <span class='sr-only'>Toggle Dropdown</span>
                    </button>
                    <div class='dropdown-menu' role='menu'>
                      <a class='dropdown-item' href='review?id={$row['Customer']}'>Gestionar</a>
          
                      <div class='dropdown-divider'></div>
                    </div>
                  </div>
 
                </a> </td> 


            </tr>";
  }

  echo "</table>";

}
else {
  $query = "SELECT G.* FROM Gestiones G
  INNER JOIN MORAS M ON TRIM(G.Customer) = M.CUSTOMER_ID
  INNER JOIN NomenclaturaContacto N ON N.CodigoNomen  = G.Nomenclatura
    WHERE N.CodigoNomen = 7
    AND G.FechaCompromiso -  CURDATE() = 0
    AND M.CodigoEmpleado = '" . $u . "'";
  $stmt = $dbh->query($query);
  $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($results as $row) {
      echo "<tr>
      <td>{$row['Customer']}</td>
      <td>{$row['DesGestion']}</td>
      <td>{$row['FechaGestion']}</td>
      <td>{$row['UserGestion']}</td>
      <td>{$row['FechaCompromiso']}</td>            

      <td>                 
      <div class'btn-group'>
          <button type='button' class='btn btn-success'>Action</button>
          <button type='button' class='btn btn-success dropdown-toggle' data-toggle='dropdown'>
            <span class='sr-only'>Toggle Dropdown</span>
          </button>
          <div class='dropdown-menu' role='menu'>
            <a class='dropdown-item' href='review?id={$row['Customer']}'>Gestionar</a>

            <div class='dropdown-divider'></div>
          </div>
        </div>

      </a> </td>
            </tr>";
  }

  echo "</table>";

}


}

     catch (PDOException $e) {
    // Manejar cualquier excepción durante la conexión o consulta
    echo "Error: " . $e->getMessage();
}
$dbh = null;
?>
