<?php
$host = "localhost:3306";
$user = "root";
$dbname = "Loja_Geek";
$password = "root";

$conn = new mysqli($host, $user, $password, $dbname);

if($conn->connect_error){
    die("Falha na conexão" . $conn->connect_error);
}