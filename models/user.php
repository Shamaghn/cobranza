<?php
try {
    require_once "config/config.php";
    require_once "views/partes/js_tables.php";

    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $query = "SELECT * FROM Usuarios
    WHERE Estado in (1, 2)";
    $stmt = $dbh->query($query);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($results as $row) {
        echo "<tr>
                <td>{$row['CodEmpleado']}</td>
                <td>{$row['NombreCompleto']}</td>
                <td>{$row['Perfil']}</td>
                <td>{$row['Estado']}</td> 
                <td>                 
                    <div class='btn-group'>
                        <button type='button' class='btn btn-success'>Action</button>
                        <button type='button' class='btn btn-success dropdown-toggle' data-toggle='dropdown'>
                            <span class='sr-only'>Toggle Dropdown</span>
                        </button>
                    
                        <div class='dropdown-menu' role='menu'>
                                          
                            <a class='dropdown-item' href='PerfilGestor?id={$row['CodEmpleado']}'>Asignar Perfil de Gestor</a>
                            <div class='dropdown-divider'></div>
                            <a class='dropdown-item' href='editarperfil?id={$row['CodEmpleado']}'>Editar Perfil de Gestor</a>
                            <div class='dropdown-divider'></div>
                            <a class='dropdown-item' href='deleteU?id={$row['CodEmpleado']}'>Eliminar Usuario</a>
                            <div class='dropdown-divider'></div>
                       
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


<?php include_once "views/models/GestoresModel.php"; ?>



<script>
    function abrirModal(rowIndex) {
        var table = document.getElementById("TblCartera");
        var row = table.rows[rowIndex + 1]; // Sumar 1 para saltar el encabezado de la tabla
        var codigoEmpleado = row.cells[0].innerText;
        var nombreEmpleado = row.cells[1].innerText;
        var perfilEmpleado = row.cells[2].innerText;
        var estadoEmpleado = row.cells[3].innerText;

        document.getElementById("codigoEmpleado").value = codigoEmpleado;
        document.getElementById("nombreEmpleado").value = nombreEmpleado;
        document.getElementById("perfilEmpleado").value = perfilEmpleado;
        document.getElementById("estadoEmpleado").value = estadoEmpleado;

        $('#modal-default').modal('show');
    }

    function guardarCambios() {
        var codigoEmpleado = document.getElementById("codigoEmpleado").value;
        var nombreEmpleado = document.getElementById("nombreEmpleado").value;
        var perfilEmpleado = document.getElementById("perfilEmpleado").value;
        var estadoEmpleado = document.getElementById("estadoEmpleado").value;

        // Aquí puedes realizar las acciones necesarias para guardar los cambios
        console.log("Código Empleado:", codigoEmpleado);
        console.log("Nombre:", nombreEmpleado);
        console.log("Perfil:", perfilEmpleado);
        console.log("Estado:", estadoEmpleado);

        // Por ejemplo, puedes enviar los datos a través de AJAX para guardarlos en el servidor
        // $.ajax({
        //     type: "POST",
        //     url: "guardar_cambios.php",
        //     data: {
        //         codigoEmpleado: codigoEmpleado,
        //         nombreEmpleado: nombreEmpleado,
        //         perfilEmpleado: perfilEmpleado,
        //         estadoEmpleado: estadoEmpleado
        //     },
        //     success: function(response) {
        //         console.log(response);
        //     },
        //     error: function(xhr, status, error) {
        //         console.error(error);
        //     }
        // });
    }
</script>


