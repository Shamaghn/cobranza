DELIMITER //

CREATE OR REPLACE PROCEDURE InsertGestion(
    IN p_Customer VARCHAR(255),
    IN p_DesGestion TEXT,
    IN p_FechaCompromiso DATE,
    IN p_Nomenclatura VARCHAR(50),
    IN p_TipoContacto VARCHAR(50),
    IN p_TipoGestion VARCHAR(50),
    IN p_UserGestion VARCHAR(50),
    IN p_ContratoOnbase VARCHAR(02),
    IN p_Referencia VARCHAR(02)
)
BEGIN
    INSERT INTO Gestiones (Customer, DesGestion, FechaCompromiso, Nomenclatura, TipoContacto, TipoGestion, UserGestion, ContratoOnbase, Referencia) 
    VALUES (p_Customer, p_DesGestion, p_FechaCompromiso, p_Nomenclatura, p_TipoContacto, p_TipoGestion, p_UserGestion, p_ContratoOnbase, p_Referencia);
END //

DELIMITER ;

