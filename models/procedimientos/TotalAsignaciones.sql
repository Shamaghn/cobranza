 DELIMITER //

CREATE or REPLACE PROCEDURE TOTAL_ASIGNACION (
    IN p_CodigoEmpleado VARCHAR(20)
)
BEGIN
SELECT A.COD_ID, A.CUSTOMER_ID, A.CLIENTE, A.MORA, A.BILLCYCLE, A.SALDO
    FROM asignacionmovil A
     JOIN MORASM M ON A.CUSTOMER_ID = M.CUSTOMER_ID
     where M.CodigoEmpleado =  p_CodigoEmpleado
      AND NOT EXISTS (
        SELECT 1
        FROM Gestiones G
        WHERE G.customer = M.CUSTOMER_ID);
END //

DELIMITER ;