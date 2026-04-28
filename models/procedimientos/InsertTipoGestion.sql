DELIMITER //

CREATE OR REPLACE PROCEDURE InsertTipoGestion(
    IN p_TGestion VARCHAR(255)
)
BEGIN
    INSERT INTO TipoGestion (TGestion) VALUES (p_TGestion);
END //

DELIMITER ;