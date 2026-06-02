<?php

$host = "localhost";
$user = "root";
$pass = "";
$db = "agendsaude2";

$conn = new mysqli(
    $host,
    $user,
    $pass,
    $db
);

if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}
?>