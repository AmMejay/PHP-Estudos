<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "api";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}
// echo "<pre>";
// var_dump($conn);
// echo "</pre>";
