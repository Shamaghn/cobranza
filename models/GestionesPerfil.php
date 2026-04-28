<?php
try {
require_once "config/config.php";
require_once "views/partes/js_tables.php";


    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $query = "SELECT g.Customer CLI , g.FechaGestion FECH, g.UserGestion USERG,  g.DesGestion DEG, tp.TGestion TGE, r.DescNomen DESR
    FROM Gestiones g, TipoGestion tp, NomenclaturaContacto r
    where g.TipoGestion = tp.CodTipoGestion
    and g.TipoContacto = r.CodigoNomen";
    $stmt = $dbh->query($query);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
  
      foreach ($results as $row) {
        echo "<tr>
                <td>{$row['FECH']}</td>
                <td>{$row['DEG']}</td>
     
              </tr>";
    }

    echo "</table>";
} catch (PDOException $e) {
    // Manejar cualquier excepción durante la conexión o consulta
    echo "Error: " . $e->getMessage();
}
?>
