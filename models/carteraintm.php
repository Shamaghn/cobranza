<?php
try {
  require_once "config/config.php";
  require_once "views/partes/js_tables.php";
  require_once "models/UserPermisos.php";


  $dbh2->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


  if ($p == 1) {
    $query = "SELECT CONCAT(T.primernombre, ' ', T.segundonombre, ' ', T.primerapellido, ' ', T.segundoapellido) AS NOMBRE, T.*  FROM tbl_clientes_movil T";
    $stmt = $dbh2->query($query);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($results as $row) {
      echo "<tr>
          <td>{$row['identidad']}</td>
                <td>{$row['NOMBRE']}</td>
                <td>{$row['telefonocontacto']}</td>
                <td>{$row['refer_familiar']}</td>
                <td>{$row['tel_familiar']}</td>
                <td>{$row['referencia_laboral']}</td>
                 <td>{$row['info_tel_laboral']}</td>
                 <td>{$row['fecha_ingreso_venta']}</td>
                <td>                 
                <div class'btn-group'>
                    <button type='button' class='btn btn-success'>Action</button>
                    <button type='button' class='btn btn-success dropdown-toggle' data-toggle='dropdown'>
                      <span class='sr-only'>Toggle Dropdown</span>
                    </button>
                    <div class='dropdown-menu' role='menu'>
                      <a class='dropdown-item' href='reviewintm?id={$row['identidad']}'>Gestionar</a>
          
                      <div class='dropdown-divider'></div>
                    </div>
                  </div>
 
                </a> </td>
              </tr>";
    }

    echo "</table>";
  } else {

    $query = "SELECT CONCAT(T.primernombre, ' ', T.segundonombre, ' ', T.primerapellido, ' ', T.segundoapellido) AS NOMBRE, T.*  FROM tbl_clientes_movil T";
    $stmt = $dbh2->query($query);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($results as $row) {
      echo "<tr>
      <td>{$row['identidad']}</td>
                <td>{$row['NOMBRE']}</td>
                <td>{$row['telefonocontacto']}</td>
                <td>{$row['refer_familiar']}</td>
                <td>{$row['tel_familiar']}</td>
                <td>{$row['referencia_laboral']}</td>
                 <td>{$row['info_tel_laboral']}</td>
                <td>                 
                <div class'btn-group'>
                    <button type='button' class='btn btn-success'>Action</button>
                    <button type='button' class='btn btn-success dropdown-toggle' data-toggle='dropdown'>
                      <span class='sr-only'>Toggle Dropdown</span>
                    </button>
                    <div class='dropdown-menu' role='menu'>
                      <a class='dropdown-item' href='reviewintm'>Gestionar</a>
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