<?php
include "conexao.php";

$nome = $_POST['nome'];
$email = $_POST['email'];
$senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

$sql = "INSERT INTO usuarios (nome,email,senha)
VALUES ('$nome','$email','$senha')";

$conn->query($sql);

header("Location: index.php");
?>

<?php
include "conexao.php";

$nome = trim($_POST['nome']);
$email = trim($_POST['email']);
$senha = trim($_POST['senha']);

if(strlen($nome) < 3){
die("Nome inválido");
}

if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
die("Email inválido");
}

if(strlen($senha) < 6){
die("Senha precisa ter no mínimo 6 caracteres");
}

$senhaHash = password_hash($senha, PASSWORD_DEFAULT);

$sql = "INSERT INTO usuarios (nome,email,senha)
VALUES ('$nome','$email','$senhaHash')";

$conn->query($sql);

header("Location: index.php");
?>