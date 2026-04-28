

<?php
try {
require_once "config/config.php";
require_once "views/partes/js_tables.php";
require_once "models/UserPermisos.php";


    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


  if ($p == 1){
    
    // Prepara la consulta con el parámetro
    $query = "CALL MORA4C94_PROCEDIMIENTO(:codigoEmpleado)";
    
    // Prepara el statement
    $stmt = $dbh->prepare($query);
    
    // Vincula el parámetro con el valor
    $stmt->bindParam(':codigoEmpleado', $u, PDO::PARAM_STR);
    
    // Ejecuta la consulta
    $stmt->execute();
    
    // Obtiene los resultados
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
  
      foreach ($results as $row) {
        echo "<tr>
                <td>{$row['COD_ID']}</td>
                <td>{$row['CUSTOMER_ID']}</td>
                <td>{$row['CLIENTE']}</td>
                <td>{$row['MORA']}</td>
                <td>{$row['BILLCYCLE']}</td>
                <td>{$row['SALDO']}</td>
                <td>                 
                <div class'btn-group'>
                    <button type='button' class='btn btn-success'>Action</button>
                    <button type='button' class='btn btn-success dropdown-toggle' data-toggle='dropdown'>
                      <span class='sr-only'>Toggle Dropdown</span>
                    </button>
                    <div class='dropdown-menu' role='menu'>
                      <a class='dropdown-item' href='review?id={$row['CUSTOMER_ID']}'>Gestionar</a>
                      <a class='dropdown-item' href='#'>Historial de gestiones</a>
                      <div class='dropdown-divider'></div>
                    </div>
                  </div>
 
                </a> </td>

              </tr>";
    }

    echo "</table>";

  }

  else {
  

    // Prepara la consulta con el parámetro
    $query = "CALL MORA4C94_PROCEDIMIENTO(:codigoEmpleado)";
    
    // Prepara el statement
    $stmt = $dbh->prepare($query);
    
    // Vincula el parámetro con el valor
    $stmt->bindParam(':codigoEmpleado', $u, PDO::PARAM_STR);
    
    // Ejecuta la consulta
    $stmt->execute();
    
    // Obtiene los resultados
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
  
      foreach ($results as $row) {
        echo "<tr>
                <td>{$row['COD_ID']}</td>
                <td>{$row['CUSTOMER_ID']}</td>
                <td>{$row['CLIENTE']}</td>
                <td>{$row['MORA']}</td>
                <td>{$row['BILLCYCLE']}</td>
                <td>{$row['SALDO']}</td>
                <td>                 
                <div class'btn-group'>
                    <button type='button' class='btn btn-success'>Action</button>
                    <button type='button' class='btn btn-success dropdown-toggle' data-toggle='dropdown'>
                      <span class='sr-only'>Toggle Dropdown</span>
                    </button>
                    <div class='dropdown-menu' role='menu'>
                      <a class='dropdown-item' href='review?id={$row['CUSTOMER_ID']}'>Gestionar</a>
                      <a class='dropdown-item' href='#'>Historial de gestiones</a>
                      <div class='dropdown-divider'></div>
                    </div>
                  </div>
 
                </a> </td>

              </tr>";
    }

    echo "</table>"; }
} catch (PDOException $e) {
    // Manejar cualquier excepción durante la conexión o consulta
    echo "Error: " . $e->getMessage();
}
$dbh = null;
?>
