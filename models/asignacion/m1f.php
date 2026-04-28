<?php
require_once "config/config.php";
$query = "CREATE OR REPLACE TABLE mora1f AS
WITH RankedAsignacion AS (
    SELECT DISTINCT contrato,
           ROW_NUMBER() OVER (ORDER BY contrato) AS row_num
    FROM asignacionfija
    WHERE mora = 1
    group by contrato
),
RankedGestores AS (
    SELECT CodigoEmpleado,
           ROW_NUMBER() OVER (ORDER BY CodigoEmpleado) AS row_num2
    FROM TblGestores
    WHERE Estado = 2
)
SELECT a.*, g.*
FROM RankedGestores g
JOIN RankedAsignacion a ON MOD(a.row_num - 1, (SELECT COUNT(*) FROM RankedGestores)) = g.row_num2 - 1;";
    $stmt = $dbh->query($query);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);   