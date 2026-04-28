<?php
require_once "config/config.php";
$query = "CALL  MM2C46_ALMACENADO ();";
    $stmt = $dbh->query($query);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);   