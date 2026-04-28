
--Cuentas Asignadas --

DELIMITER $$

CREATE OR REPLACE PROCEDURE ObtenerCuentasAsignadasC94()
BEGIN
    SELECT 
        M.CodigoEmpleado, 
        G.NombreCompleto, 	
        SUM(CASE 
            WHEN A.MORA < 31 THEN 1
            ELSE 0
        END) AS MORA1,
        SUM(CASE 
            WHEN A.MORA BETWEEN 31 AND 60 THEN 1
            ELSE 0
        END) AS MORA2,
        SUM(CASE 
            WHEN A.MORA BETWEEN 61 AND 90 THEN 1
            ELSE 0
        END) AS MORA3,
        SUM(CASE 
            WHEN A.MORA BETWEEN 91 AND 120 THEN 1
            ELSE 0
        END) AS MORA4,
        SUM(CASE 
            WHEN A.MORA > 120 THEN 1
            ELSE 0
        END) AS MORA5,
        FORMAT(COUNT(A.CUSTOMER_ID), 0) AS CANTIDAD_TOTAL
    FROM 
        MORASM M
    INNER JOIN 
        asignacionmovil A ON M.CUSTOMER_ID = A.CUSTOMER_ID
    INNER JOIN 
        TblGestores G ON M.CodigoEmpleado = G.CodigoEmpleado 
        AND A.BILLCYCLE = 94
    GROUP BY  
        M.CodigoEmpleado, 
        G.NombreCompleto;
END$$

DELIMITER ;



--MONTO Asignadas --

DELIMITER $$

CREATE PROCEDURE MontoAsignado(IN ciclo INT)
BEGIN
    SELECT 
        M.CodigoEmpleado, 
        G.NombreCompleto, 	
        CONCAT('$', FORMAT(SUM(CASE 
            WHEN A.MORA < 31 THEN A.SALDO
            ELSE 0
        END), 2)) AS MORA1,
        CONCAT('$', FORMAT(SUM(CASE 
            WHEN A.MORA BETWEEN 31 AND 60 THEN A.SALDO
            ELSE 0
        END), 2)) AS MORA2,
        CONCAT('$', FORMAT(SUM(CASE 
            WHEN A.MORA BETWEEN 61 AND 90 THEN A.SALDO
            ELSE 0
        END), 2)) AS MORA3,
        CONCAT('$', FORMAT(SUM(CASE 
            WHEN A.MORA BETWEEN 91 AND 120 THEN A.SALDO
            ELSE 0
        END), 2)) AS MORA4,
        CONCAT('$', FORMAT(SUM(CASE 
            WHEN A.MORA > 120 THEN A.SALDO
            ELSE 0
        END), 2)) AS MORA5
    FROM 
        MORASM M
    INNER JOIN 
        asignacionmovil A ON M.CUSTOMER_ID = A.CUSTOMER_ID
    INNER JOIN 
        TblGestores G ON M.CodigoEmpleado = G.CodigoEmpleado 
    WHERE 
        A.BILLCYCLE = ciclo
    GROUP BY  
        M.CodigoEmpleado, 
        G.NombreCompleto;
END$$

DELIMITER ;