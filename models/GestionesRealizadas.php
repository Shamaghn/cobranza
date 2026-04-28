<?php
try {
require_once "config/config.php";
require_once "views/partes/js_tables.php";
require_once "models/UserPermisos.php";


    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

   if ($p == 1) {
    $query = "SELECT g.Customer CLI , g.FechaGestion FECH, g.UserGestion USERG,  g.DesGestion DEG, tp.TGestion TGE, r.DescNomen DESR
    FROM Gestiones g, TipoGestion tp, NomenclaturaContacto r
    where g.TipoGestion = tp.CodTipoGestion
    and g.TipoContacto = r.CodigoNomen";
    $stmt = $dbh->query($query);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
  
      foreach ($results as $row) {
        echo "<tr>
                <td>{$row['CLI']}</td>
                <td>{$row['FECH']}</td>
                <td>{$row['USERG']}</td>
                <td>{$row['DEG']}</td>
                <td>{$row['TGE']}</td>
                <td>{$row['DESR']}</td>         
  

              </tr>";
    }

    echo "</table>";
   }else {
    $query = "SELECT g.Customer CLI , g.FechaGestion FECH, g.UserGestion USERG,  g.DesGestion DEG, tp.TGestion TGE, r.DescNomen DESR
    FROM Gestiones g, TipoGestion tp, NomenclaturaContacto r, MORAS P
    where g.TipoGestion = tp.CodTipoGestion
    and g.TipoContacto = r.CodigoNomen
    AND g.Customer = P.CUSTOMER_ID
    AND P.CodigoEmpleado = '" . $co . "' ";
    $stmt = $dbh->query($query);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
  
      foreach ($results as $row) {
        echo "<tr>
                <td>{$row['CLI']}</td>
                <td>{$row['FECH']}</td>
                <td>{$row['USERG']}</td>
                <td>{$row['DEG']}</td>
                <td>{$row['TGE']}</td>
                <td>{$row['DESR']}</td>         
  

              </tr>";
    }

    echo "</table>";
   }
} catch (PDOException $e) {
    // Manejar cualquier excepción durante la conexión o consulta
    echo "Error: " . $e->getMessage();
}
?>
