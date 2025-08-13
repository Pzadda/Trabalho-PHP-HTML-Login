<?php
include("conexao.php");

$nome = $_POST["nome"];
$email = $_POST["email"];
$senha = $_POST["senha"];


if ($conn->connect_error) {
    die("" . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST["nome"];
    $email = $_POST["email"];
    $senha = password_hash($senha,  PASSWORD_DEFAULT);
}

$sql = "SELECT * FROM usuario WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows > 0) {
    echo "Usuario ja cadastrado";
} else {
    $sql = "INSERT INTO usuario (Nome, email, senha) VALUES(?,?,?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $nome, $email, $senha);
}

if ($stmt->execute()) {
    echo "Cadastro Realizado com sucesso";
} else {
    echo "Erro ao cadastrar: " . $stmt->error;
}

echo "<br><a href='FormLogin.html'>login";


$stmt->close();
$conn->close();
?>