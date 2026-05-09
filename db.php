<?php 
try {
    $host = '127.0.0.1';
    $db = 'system_school';
    $username = 'root';
    $password = '';
    $port = 3306;
    $pdo = new PDO("mysql:host=$host; dbname=$db", $username, $password  );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}

?>     
