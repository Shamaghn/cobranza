<?php
$host = '50.31.177.117:3306'; 
$dbname = 'ywftzdct_cobranza';
$user = 'ywftzdct_ongs';
$pass = 'temp%12355';
$charset = 'utf8mb4';

try {
    $dbh = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


} catch (PDOException $e) {
    echo "Error de conexión: " . $e->getMessage();
}


$dbname2 = 'ywftzdct_PayManager';
$user2 = 'ywftzdct_adminsys';
$pass2 = 'Templ%123';

try {
    $dbh2 = new PDO("mysql:host=$host;dbname=$dbname2", $user2, $pass2);
    $dbh2->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Error de conexión: " . $e->getMessage();
}

