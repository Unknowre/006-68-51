<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "business";

try {
    $conn = new PDO("mysql:HOST=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Connected successfully";
} catch (PDOException $e) {
    echo "Connection Failed:" . $e->getMessage();
}
