

<?php
try {
require_once "config/config.php";
require_once "views/partes/js_tables.php";
require_once "models/UserPermisos.php";


    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


  if ($p == 1){
    $query = "SELECT A.contrato, A.cliente, A.identidad, FORMAT(SUM(A.saldo),2) AS SAL, MAX(A.mora) AS MOR
    FROM asignacionfija A
    JOIN ASIGNACION_FIJA M ON A.contrato = M.contrato
    WHERE M.CodigoEmpleado = '" . $u . "'
    AND NOT EXISTS (
        SELECT 1
        FROM gestionesintf G
        WHERE TRIM(G.contrato) = TRIM(M.contrato)
    )
    GROUP BY A.contrato, A.cliente, A.identidad;
           ";
    $stmt = $dbh->query($query);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
  
      foreach ($results as $row) {
        echo "<tr>
                <td>{$row['contrato']}</td>
                <td>{$row['cliente']}</td>
                <td>{$row['identidad']}</td>
                <td>{$row['SAL']}</td>
                <td>{$row['MOR']}</td>
                <td>                 
                <div class'btn-group'>
                    <button type='button' class='btn btn-success'>Action</button>
                    <button type='button' class='btn btn-success dropdown-toggle' data-toggle='dropdown'>
                      <span class='sr-only'>Toggle Dropdown</span>
                    </button>
                    <div class='dropdown-menu' role='menu'>
                      <a class='dropdown-item' href='reviewf?id={$row['contrato']}'>Gestionar</a>
          
                      <div class='dropdown-divider'></div>
                    </div>
                  </div>
 
                </a> </td>
              </tr>";
    }

    echo "</table>";

  }

  else {

    $query = "SELECT A.contrato, A.cliente, A.identidad, FORMAT(SUM(A.saldo),2) SAL, MAX(A.mora) MOR
    FROM asignacionfija A";
    $stmt = $dbh->query($query);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
  
      foreach ($results as $row) {
        echo "<tr>
        <td>{$row['contrato']}</td>
        <td>{$row['cliente']}</td>
        <td>{$row['identidad']}</td>
        <td>{$row['SAL']}</td>
        <td>{$row['MOR']}</td>
                <td>                 
                <div class'btn-group'>
                    <button type='button' class='btn btn-success'>Action</button>
                    <button type='button' class='btn btn-success dropdown-toggle' data-toggle='dropdown'>
                      <span class='sr-only'>Toggle Dropdown</span>
                    </button>
                    <div class='dropdown-menu' role='menu'>
                      <a class='dropdown-item' href='review?id={$row['contrato']}'>Gestionar</a>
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
?>
