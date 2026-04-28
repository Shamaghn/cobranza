<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $inicio = $_POST['finicio'];
    $fin = $_POST['ffin'] ?? '';


    try {


        $query13 = "SELECT 
                      G.UserGestion AS GES,
                      GG.NombreCompleto AS NOM,
                      A.BILLCYCLE AS CI,
                      DATE_FORMAT(G.FechaGestion, '%d/%m/%Y') AS FC,
                      CASE
                      WHEN MORA < 31 THEN 'MORA 1'
                      WHEN MORA BETWEEN 31 AND 90 THEN 'MORA 2_3'
                      WHEN MORA > 91 THEN 'MORA 4+'
                      END TMORA,
                      A.CUSTOMER_ID AS CUS,
                      A.CLIENTE AS CLI,
                      A.CEDULA AS CED,
                      A.EMAIL AS COR,
                      A.SALDO AS SALD,
                      N.DescNomen AS DESCN,
                      T.TGestion AS GEST,
                      G.FechaCompromiso AS FEC,
                      G.DesGestion AS DESGG,
                      G.ContratoOnbase AS CO,
                    G.Referencia AS RE,
                    A.TELEFONO_NUEVO_1 AS N1,
                    A.TELEFONO_NUEVO_2 AS N2,
                      A.NOMBRE_REF_1 AS REF1,
                      A.TELEF_REF_1 AS TEL1,
                      A.NOMBRE_REF_2 AS REF2,
                      A.TELEF_REF_2 AS TEL2,
                      A.NOMBRE_REF_3 AS REF3,
                      A.TELEF_REF_3 AS TEL3                      
                  FROM 
                      asignacionmovil A
                  JOIN 
                       PARAMETRIZADO G ON A.CUSTOMER_ID = REPLACE(G.Customer, ' ' , '')
                  JOIN 
                      TblGestores GG ON REPLACE(G.UserGestion, ' ' , '') = REPLACE(GG.CodigoEmpleado, ' ' , '')
                  JOIN 
                      NomenclaturaContacto N ON G.TipoContacto = N.CodigoNomen
                  JOIN 
                      TipoGestion T ON G.TipoGestion = T.CodTipoGestion
                  WHERE 
                  G.FechaGestion BETWEEN '$inicio' AND '$fin';";
        $stmt13 = $dbh->query($query13);
        $results13 = $stmt13->fetchAll(PDO::FETCH_ASSOC);

        foreach ($results13 as $row) {
            echo "<tr>
                                  <td>{$row['GES']}</td>
                                  <td>{$row['NOM']}</td>
                                  <td>{$row['CI']}</td>
                                  <td>{$row['FC']}</td>
                   <td>{$row['TMORA']}</td>
                                  <td>{$row['CUS']}</td>
                                  <td>{$row['CLI']}</td>
                                  <td>{$row['CED']}</td>
                                  <td>{$row['COR']}</td>
                  
                                  <td>{$row['SALD']}</td>
                                  <td>{$row['GEST']}</td>
                                  
                                  <td>{$row['DESCN']}</td>
                                  <td>{$row['FEC']}</td>
                                  
                                  <td>{$row['DESGG']}</td>
<td>{$row['CO']}</td>
<td>{$row['RE']}</td>
<td>{$row['N1']}</td>
<td>{$row['N2']}</td>


                                  <td>{$row['REF1']}</td>
                                  <td>{$row['TEL1']}</td>
                                  <td>{$row['REF2']}</td>
                                  <td>{$row['TEL2']}</td>
                                  <td>{$row['REF3']}</td>
                                  <td>{$row['TEL3']}</td>
                                 
                  
                                  
                                </tr>";
        }

        echo "</table>";
    } catch (PDOException $e) {
        // Manejar cualquier excepción durante la conexión o consulta
        echo "Error: " . $e->getMessage();
    }
}