<?php
try {
    include_once "config/config.php";
    require_once "views/partes/js_tables.php";

    try {
        // Crear una instancia de PDO
        $dbh11 = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
        $dbh11->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        // Manejar cualquier excepci��n durante la conexi��n
        echo "Error de conexi��n: " . $e->getMessage();
        exit; // Terminar el script si no hay conexi��n
    }

    // Aseg��rate de que $results5 est�� definido y no sea null antes de usar count()
    if (isset($results5) && count($results5) > 0) {
        foreach ($results5 as $row) {
            $cone = $row['identprueba'];
        }

        $query11 = "SELECT B.EMPRESA, B.RAZON, B.DIREMP, B.TELEMP, B.CIUDAD, B.TEL, B.MOVIL, B.DIREC2  
                    FROM BaseIHSS B
                    WHERE REPLACE(B.IDENTIDAD, '-', '') = :cone";
        $stmt11 = $dbh11->prepare($query11);
        $stmt11->bindParam(':cone', $cone);
        $stmt11->execute();
        $results11 = $stmt11->fetchAll(PDO::FETCH_ASSOC);

        foreach ($results11 as $row) {
            echo "<tr>
                    <td>{$row['EMPRESA']}</td>
                    <td>{$row['RAZON']}</td>
                    <td>{$row['DIREMP']}</td>
                    <td>{$row['TELEMP']}</td>   
                    <td>{$row['CIUDAD']}</td>   
                    <td>{$row['TEL']}</td> 
                    <td>{$row['MOVIL']}</td>     
                    <td>{$row['DIREC2']}</td>                 
                  </tr>";
        }
    } else {
        echo "No hay datos disponibles.";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

$dbh = null;
?>
