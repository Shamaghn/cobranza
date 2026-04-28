CREATE INDEX idx_reporteria_customer_id ON reporteria (CUSTOMER_ID);
CREATE INDEX idx_gestiones_customer ON Gestiones (Customer);
CREATE INDEX idx_gestiones_fecha_gestion ON Gestiones (FechaGestion);
CREATE INDEX idx_tblgestores_codigo_empleado ON TblGestores (CodigoEmpleado);
CREATE INDEX idx_nomenclatura_contacto_codigo_nomen ON NomenclaturaContacto (CodigoNomen);
CREATE INDEX idx_tipo_gestion_cod_tipo_gestion ON TipoGestion (CodTipoGestion);
