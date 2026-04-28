DELIMITER $$

CREATE OR REPLACE PROCEDURE MM1C46_ALMACENADO ()
BEGIN
    -- Crear la tabla
    CREATE OR REPLACE TABLE MM1C46 AS
    WITH RankedAsignacion AS (
        SELECT CUSTOMER_ID,
               ROW_NUMBER() OVER () AS row_num
        FROM asignacionmovil
       WHERE BILLCYCLE = 46
        AND MORA < 31
    ),
    RankedGestores AS (
        SELECT CodigoEmpleado,
               ROW_NUMBER() OVER () AS row_num2
        FROM TblGestores
        where MM1 = 1
        and C46 = 1
        and Estado = 2
    )
    SELECT a.*, g.*
    FROM RankedGestores g
    JOIN RankedAsignacion a ON MOD(a.row_num - 1, (SELECT COUNT(*) FROM RankedGestores)) = g.row_num2 - 1;

    -- Crear el índice
    CREATE INDEX idx_customer_id ON MM1C46(CUSTOMER_ID);
END$$

DELIMITER ;