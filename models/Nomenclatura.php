<?php
try {
require_once "config/config.php";
require_once "views/partes/js_tables.php";


    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $query = "SELECT A.* from NomenclaturaContacto A";
    $stmt = $dbh->query($query);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
  
      foreach ($results as $row) {
        echo "<tr>
                <td>{$row['CodigoNomen']}</td>
                <td>{$row['DescNomen']}</td>
            
                <td>                 
                <div class'btn-group'>
                    <button type='button' class='btn btn-success'>Action</button>
                    <button type='button' class='btn btn-success dropdown-toggle' data-toggle='dropdown'>
                      <span class='sr-only'>Toggle Dropdown</span>
                    </button>
                    <div class='dropdown-menu' role='menu'>
                      <a class='dropdown-item' href='deleten?id={$row['CodigoNomen']}'>Eliminar</a>
                    
                    </div>
                  </div>
 
                </a> </td>
               





              </tr>";
    }

    echo "</table>";
} catch (PDOException $e) {
    // Manejar cualquier excepción durante la conexión o consulta
    echo "Error: " . $e->getMessage();
}
?>
