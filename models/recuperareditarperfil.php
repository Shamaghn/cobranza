<?php
try {

    $customer = $_GET['id'];
    $query2 = "SELECT * FROM TblGestores WHERE CodigoEmpleado = :customer";
    $stmt2 = $dbh->prepare($query2);
    $stmt2->bindParam(':customer', $customer, PDO::PARAM_STR);
    $stmt2->execute();
    $results2= $stmt2->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

?>