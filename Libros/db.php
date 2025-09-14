<?php
$host = 'sql312.infinityfree.com';
$dbname = 'if0_38675862_books';
$username = 'if0_38675862';
$password = 'CS38nGouCUSSev2';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Error de conexión: " . $e->getMessage();
}
?>
