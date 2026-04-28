<?php
try {
    require_once "config/config.php";
    require_once "views/partes/js_tables.php";

    // Verificar si la conexión se estableció correctamente
    if (!$dbh) {
        throw new PDOException("No se pudo conectar a la base de datos.");
    }

    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $query = "SELECT * FROM TblGestores";
    $stmt = $dbh->query($query);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($results as $row) {
        echo "<tr>
                <td>{$row['CodigoEmpleado']}</td>
                <td>{$row['NombreCompleto']}</td>
                <td><input type='checkbox' value='{$row['MM1']}' " . ($row['MM1'] == 1 ? 'checked' : '') . "></td>
                <td><input type='checkbox' value='{$row['MM2']}' " . ($row['MM2'] == 1 ? 'checked' : '') . "></td>
                <td><input type='checkbox' value='{$row['MM3']}' " . ($row['MM3'] == 1 ? 'checked' : '') . "></td>
                <td><input type='checkbox' value='{$row['MM4']}' " . ($row['MM4'] == 1 ? 'checked' : '') . "></td>
                <td><input type='checkbox' value='{$row['MM5']}' " . ($row['MM5'] == 1 ? 'checked' : '') . "></td>
                <td><input type='checkbox' value='{$row['Estado']}' " . ($row['Estado'] == 2 ? 'checked' : '') . "></td>
                <td>                 
                    <div class='btn-group'>
                        <button type='button' class='btn btn-success'>Action</button>
                        <button type='button' class='btn btn-success dropdown-toggle' data-toggle='dropdown'>
                          <span class='sr-only'>Toggle Dropdown</span>
                        </button>
                        <div class='dropdown-menu' role='menu'>
                          <a class='dropdown-item' href='editarperfil?id={$row['CodigoEmpleado']}'>Editar permisos</a>
                        </div>
                    </div>
                </td>
              </tr>";
    }

    echo "</table>";
} catch (PDOException $e) {
    // Manejar cualquier excepción durante la conexión o consulta
    echo "Error: " . $e->getMessage();
}
?>
