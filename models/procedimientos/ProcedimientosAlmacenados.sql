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



--MORA 2 

DELIMITER $$

CREATE OR REPLACE PROCEDURE MM2C46_ALMACENADO ()
BEGIN
    -- Crear la tabla
    CREATE OR REPLACE TABLE MM2C46 AS
    WITH RankedAsignacion AS (
        SELECT CUSTOMER_ID,
               ROW_NUMBER() OVER () AS row_num
        FROM asignacionmovil
       WHERE BILLCYCLE = 46
        AND MORA BETWEEN 31 AND 60
    ),
    RankedGestores AS (
        SELECT CodigoEmpleado,
               ROW_NUMBER() OVER () AS row_num2
        FROM TblGestores
        where MM2 = 1
        and C46 = 1
        and Estado = 2
    )
    SELECT a.*, g.*
    FROM RankedGestores g
    JOIN RankedAsignacion a ON MOD(a.row_num - 1, (SELECT COUNT(*) FROM RankedGestores)) = g.row_num2 - 1;

    -- Crear el índice
    CREATE INDEX idx_customer_id ON MM2C46(CUSTOMER_ID);
END$$

DELIMITER ;



-- MORA 3

DELIMITER $$

CREATE OR REPLACE PROCEDURE MM3C48_ALMACENADO ()
BEGIN
    -- Crear la tabla
    CREATE OR REPLACE TABLE MM3C48 AS
    WITH RankedAsignacion AS (
        SELECT CUSTOMER_ID,
               ROW_NUMBER() OVER () AS row_num
        FROM asignacionmovil
       WHERE BILLCYCLE = 48
        AND MORA BETWEEN 61 AND 90
    ),
    RankedGestores AS (
        SELECT CodigoEmpleado,
               ROW_NUMBER() OVER () AS row_num2
        FROM TblGestores
        where MM3 = 1
        and C48 = 1
        and Estado = 2
    )
    SELECT a.*, g.*
    FROM RankedGestores g
    JOIN RankedAsignacion a ON MOD(a.row_num - 1, (SELECT COUNT(*) FROM RankedGestores)) = g.row_num2 - 1;

    -- Crear el índice
    CREATE INDEX idx_customer_id ON MM3C48(CUSTOMER_ID);
END$$

DELIMITER ;


-- MORA 4

DELIMITER $$

CREATE OR REPLACE PROCEDURE MM4C46_ALMACENADO ()
BEGIN
    -- Crear la tabla
    CREATE OR REPLACE TABLE MM4C46 AS
    WITH RankedAsignacion AS (
        SELECT CUSTOMER_ID,
               ROW_NUMBER() OVER () AS row_num
        FROM asignacionmovil
       WHERE BILLCYCLE = 46
        AND MORA BETWEEN 91 AND 120
    ),
    RankedGestores AS (
        SELECT CodigoEmpleado,
               ROW_NUMBER() OVER () AS row_num2
        FROM TblGestores
        where MM4 = 1
        and C46 = 1
        and Estado = 2
    )
    SELECT a.*, g.*
    FROM RankedGestores g
    JOIN RankedAsignacion a ON MOD(a.row_num - 1, (SELECT COUNT(*) FROM RankedGestores)) = g.row_num2 - 1;

    -- Crear el índice
    CREATE INDEX idx_customer_id ON MM4C46(CUSTOMER_ID);
END$$

DELIMITER ;

--- MORA 5

DELIMITER $$

CREATE OR REPLACE PROCEDURE MM5C94_ALMACENADO ()
BEGIN
    -- Crear la tabla
    CREATE OR REPLACE TABLE MM5C94 AS
    WITH RankedAsignacion AS (
        SELECT CUSTOMER_ID,
               ROW_NUMBER() OVER () AS row_num
        FROM asignacionmovil
       WHERE BILLCYCLE = 94
        AND MORA > 120
    ),
    RankedGestores AS (
        SELECT CodigoEmpleado,
               ROW_NUMBER() OVER () AS row_num2
        FROM TblGestores
        where MM5 = 1
        and C94 = 1
        and Estado = 2
    )
    SELECT a.*, g.*
    FROM RankedGestores g
    JOIN RankedAsignacion a ON MOD(a.row_num - 1, (SELECT COUNT(*) FROM RankedGestores)) = g.row_num2 - 1;

    -- Crear el índice
    CREATE INDEX idx_customer_id ON MM5C94(CUSTOMER_ID);
END$$

DELIMITER ;
