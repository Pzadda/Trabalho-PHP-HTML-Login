<?php
$SERVER = "localhost";
$user = "root";
$password = "aluno";
$database = "login";
$conn = new mysqli($SERVER, $user, $password, $database);

if ($conn->connect_error) {
    die("Error: " . $conn->connect_error);
}
?>