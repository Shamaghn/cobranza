<?php
require_once "config/config.php";
$query = "CALL  MM3C94_ALMACENADO ();";
    $stmt = $dbh->query($query);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);   