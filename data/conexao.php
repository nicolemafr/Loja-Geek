<?php
$host = "localhost:3306";
$user = "root";
$dbname = "Loja_Geek";
$password = "Alisson050698";

$conn = new mysqli($host, $user, $password, $dbname);

if($conn->connect_error){
    die("Falha na conexão" . $conn->connect_error);
}