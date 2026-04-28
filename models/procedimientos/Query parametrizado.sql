CREATE OR REPLACE VIEW `PARAMETRIZADO` AS SELECT `P`.`Contador` AS `Contador`, `P`.`Customer` AS `Customer`,
`P`.`DesGestion` AS `DesGestion`, `P`.`FechaGestion` AS `FechaGestion`, `P`.`UserGestion` AS `UserGestion`,
`P`.`Nomenclatura` AS `Nomenclatura`, `P`.`TipoContacto` AS `TipoContacto`, `P`.`TipoGestion` AS `TipoGestion`,
`P`.`FechaCompromiso` AS `FechaCompromiso`,
`P`.`ContratoOnbase` AS `ContratoOnbase`,
`P`.`Referencia` AS `Referencia`
FROM `Gestiones` AS `P`
WHERE month(`P`.`FechaGestion`) = month(curdate())
AND year(`P`.`FechaGestion`) = year(curdate()) ;