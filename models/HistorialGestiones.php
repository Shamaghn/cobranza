<?php
include_once "config/config.php";
require_once "views/partes/js_tables.php";

try {
    // Crear una instancia de PDO
    $dbh = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Manejar cualquier excepción durante la conexión
    echo "Error de conexión: " . $e->getMessage();
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['id'])) {
    $identidad = $_GET['id'];

    try {
        $query = "SELECT G.*, N.DescNomen 
                  FROM Gestiones G
                  INNER JOIN MORAS M ON TRIM(G.Customer) = M.CUSTOMER_ID
                  INNER JOIN NomenclaturaContacto N ON N.CodigoNomen = G.Nomenclatura
                  WHERE N.CodigoNomen = 7
                  AND DATE(G.FechaCompromiso) = CURDATE()
                  AND TRIM(G.Customer) = TRIM(:identidad)";
        
        $stmt = $dbh->prepare($query);
        $stmt->bindParam(':identidad', $identidad, PDO::PARAM_STR);
        $stmt->execute();
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if ($results) {
            foreach ($results as $row) {
                echo "<tr>
                    <td>{$row['DesGestion']}</td>
                    <td>{$row['FechaGestion']}</td>
                    <td>{$row['UserGestion']}</td>
                    <td>{$row['FechaCompromiso']}</td>
                    <td>{$row['DescNomen']}</td>
                  </tr>";
            }
        } else {
            echo "No se encontraron resultados.";
        }
    } catch (PDOException $e) {
        echo "Error en la consulta: " . $e->getMessage();
    }
} else {
    echo "Método de solicitud no válido o 'id' no está definido.";
}

$dbh = null;
?>
