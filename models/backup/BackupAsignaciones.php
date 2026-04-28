<?php
require_once "config/config.php";

$anioMes = date("Ymd");




    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $opcion = $_POST["b"];

        if ($opcion == 1){
            $query = "CREATE OR REPLACE TABLE Asignacion$anioMes AS
            SELECT * FROM MORAS";
                $stmt = $dbh->query($query);
                $results = $stmt->fetchAll(PDO::FETCH_ASSOC);   
                header("Location: $_SERVER[HTTP_REFERER]");
        } elseif ($opcion == 2) {
            $query = "CREATE OR REPLACE TABLE Cartera$anioMes AS
            SELECT * FROM asignacionmovil";
                $stmt = $dbh->query($query);
                $results = $stmt->fetchAll(PDO::FETCH_ASSOC);   
                header("Location: $_SERVER[HTTP_REFERER]");
        } elseif ($opcion == 3) {
            $query = "CREATE OR REPLACE TABLE Pagos$anioMes AS
            SELECT * FROM TblPagos";
                $stmt = $dbh->query($query);
                $results = $stmt->fetchAll(PDO::FETCH_ASSOC);   
                header("Location: $_SERVER[HTTP_REFERER]");
        } elseif ($opcion == 4) {
$archivoRespaldo = "respaldo".$aniomes . "sql";
$comando = "mysqldump -h $host -u $user -p$pass $dbname > $archivoRespaldo";
exec($comando);
if (file_exists($archivoRespaldo)) {
    echo "La base de datos se ha exportado correctamente.";
} else {
    echo "Hubo un error al exportar la base de datos.";
}
        }
        
        
        $dbh = null; }