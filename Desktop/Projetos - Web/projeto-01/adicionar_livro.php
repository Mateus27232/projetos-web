<?php
session_start();
include "conexao.php";

if(!isset($_SESSION['usuario'])){
die("Acesso negado");
}

$titulo = $_POST['titulo'];
$autor = $_POST['autor'];
$genero = $_POST['genero'];
$capa = $_POST['capa'];

$sql = "INSERT INTO livros (titulo,autor,genero,capa)
VALUES ('$titulo','$autor','$genero','$capa')";

if($conn->query($sql)){
echo "sucesso";
}else{
echo "Erro ao adicionar livro";
}
?>