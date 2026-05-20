<?php
try {
    // Online InfinityFree values sync
    $host = 'sql106.infinityfree.com'; 
    $dbname = 'if0_41963937_ecommerce2'; 
    $username = 'if0_41963937';          
    $password = '101345swetha'; // Nuvvu copy chesina password ni single quotes madhyalo paste cheyyi mowa

    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database Connection Failed: " . $e->getMessage());
}
?>