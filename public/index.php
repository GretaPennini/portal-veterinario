<?php
$pdo = new PDO('mysql:host=db;dbname=' . getenv('DB_DATABASE') . ';charset=utf8mb4', 'portal', 'db_pass123');
echo 'Conexión OK'; 

?>