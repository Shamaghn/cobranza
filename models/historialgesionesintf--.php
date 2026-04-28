<?php
try {
include_once "config/config.php";
require_once "views/partes/js_tables.php";


try {
    // Crear una instancia de PDO
    $dbh = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


} catch (PDOException $e) {
    // Manejar cualquier excepción durante la conexión
    echo "Error de conexión: " . $e->getMessage();
}


$dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $query = "SELECT G.contrato, G.desgestion, G.fechagestion, G.usergestion, G.nomenclatura, G.fechacompromiso, 
    N.descnomen, T.tgestion FROM gestionesintf G, NomenclaturaContacto N, TipoGestion T
    WHERE G.tipocontacto = N.codigonomen
    AND G.tipogestion = T.codtipogestion
    AND G.contrato = $c";
    $stmt = $dbh->query($query);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
      foreach ($results as $row) {
        echo "<tr>
                <td>{$row['desgestion']}</td>
                <td>{$row['fechagestion']}</td>
                <td>{$row['usergestion']}</td>
                <td>{$row['fechacompromiso']}</td>   
                <td>{$row['descnomen']}</td>   
                <td>{$row['tgestion']}</td>             
              </tr>";
    }


} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>

