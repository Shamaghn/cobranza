<?php
try {
    // Incluir archivos necesarios
    require_once "views/partes/js_tables.php";

    // Consulta para obtener datos de gestores
    $query5 = "SELECT * FROM TblGestores";
    $stmt5 = $dbh->query($query5);
    $results5 = $stmt5->fetchAll(PDO::FETCH_ASSOC);

    // Mostrar datos en forma de tabla
    echo " <tbody>";
    foreach ($results5 as $row) {
        echo "<tr>
                <td>{$row['CodigoEmpleado']}</td>
                <td>{$row['NombreCompleto']}</td>
                <td><input type='checkbox' value='{$row['Mora1']}' " . ($row['Mora1'] == 1 ? 'checked' : '') . "></td>
                <td><input type='checkbox' value='{$row['Mora2_3']}' " . ($row['Mora2_3'] == 1 ? 'checked' : '') . "></td>
                <td><input type='checkbox' value='{$row['Mora4']}' " . ($row['Mora4'] == 1 ? 'checked' : '') . "></td>
                <td><input type='checkbox' value='{$row['Estado']}' " . ($row['Estado'] == 2 ? 'checked' : '') . "></td>
              </tr>";
    }
    echo " </tbody>";

} catch (PDOException $e) {
    // Manejar cualquier excepción durante la conexión o consulta
    echo "Error: " . $e->getMessage();
}
?>
