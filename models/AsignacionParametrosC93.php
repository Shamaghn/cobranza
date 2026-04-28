
<?php



try {
    require_once "config/config.php";


    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


    if ($Mora == 1) {

        $query = "CREATE OR REPLACE VIEW MORA1C93 AS
        WITH RankedAsignacion AS (
            SELECT CUSTOMER_ID,
                   ROW_NUMBER() OVER () AS row_num
            FROM asignacionmovil
            WHERE CASE
    WHEN MORA < 31 THEN '1'
    WHEN MORA < 91 THEN '2'
    WHEN MORA > 90 THEN '3'
    END = 1
    AND BILLCYCLE = 93
        ),
        RankedGestores AS (
            SELECT CodigoEmpleado,
                   ROW_NUMBER() OVER () AS row_num2
            FROM TblGestores
        )
        SELECT a.*, g.*
        FROM RankedGestores g
        JOIN RankedAsignacion a ON MOD(a.row_num - 1, (SELECT COUNT(*) FROM RankedGestores))";
        $stmt = $dbh->query($query);
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);   

    } elseif ($Mora == 2) {

        $query = "CREATE OR REPLACE VIEW MORA2_2C93 AS
        WITH RankedAsignacion AS (
            SELECT CUSTOMER_ID,
                   ROW_NUMBER() OVER () AS row_num
            FROM asignacionmovil
            WHERE CASE
    WHEN MORA < 31 THEN '1'
    WHEN MORA < 91 THEN '2'
    WHEN MORA > 90 THEN '3'
    END = 2
    AND BILLCYCLE = 93
        ),
        RankedGestores AS (
            SELECT CodigoEmpleado,
                   ROW_NUMBER() OVER () AS row_num2
            FROM TblGestores
        )
        SELECT a.*, g.*
        FROM RankedGestores g
        JOIN RankedAsignacion a ON MOD(a.row_num - 1, (SELECT COUNT(*) FROM RankedGestores))";
        $stmt = $dbh->query($query);
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    } elseif ($Mora == 3){
        $query = "CREATE OR REPLACE VIEW MORA3C93 AS
    WITH RankedAsignacion AS (
        SELECT CUSTOMER_ID,
               ROW_NUMBER() OVER () AS row_num
        FROM asignacionmovil
        WHERE CASE
WHEN MORA < 31 THEN '1'
WHEN MORA < 91 THEN '2'
WHEN MORA > 90 THEN '3'
END = 3
AND BILLCYCLE = 93
    ),
    RankedGestores AS (
        SELECT CodigoEmpleado,
               ROW_NUMBER() OVER () AS row_num2
        FROM TblGestores
    )
    SELECT a.*, g.*
    FROM RankedGestores g
    JOIN RankedAsignacion a ON MOD(a.row_num - 1, (SELECT COUNT(*) FROM RankedGestores))";
    $stmt = $dbh->query($query);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    } else {
        echo "Error: Las condiciones no se cumplen.";
    }

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

$dbh = null;

?>