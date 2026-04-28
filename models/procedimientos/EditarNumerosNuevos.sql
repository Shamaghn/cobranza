DELIMITER //

CREATE OR REPLACE PROCEDURE EditarNumerosNuevos_almacenado(
    IN p_Customer_ID VARCHAR(30),
    IN p_numero1 VARCHAR(15),
    IN p_numero2 VARCHAR(15)
)
BEGIN
    UPDATE asignacionmovil 
    SET 
        TELEFONO_NUEVO_1 = p_numero1, 
        TELEFONO_NUEVO_2 = p_numero2
    WHERE CUSTOMER_ID = p_Customer_ID;
END //

DELIMITER ;
