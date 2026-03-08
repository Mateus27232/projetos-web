<?php
session_start();
include "conexao.php";

// Verifica se usuário está logado
if(!isset($_SESSION['usuario'])){
    die("Acesso negado");
}

// Recebe dados
$titulo = trim($_POST['titulo']);
$autor = trim($_POST['autor']);
$genero = trim($_POST['genero']);

// Verifica upload
if(isset($_FILES['capa']) && $_FILES['capa']['error'] === 0){

    $pasta = "uploads/";
    // Cria pasta se não existir
    if(!is_dir($pasta)){
        mkdir($pasta, 0755, true);
    }

    // Garante nome único
    $nomeArquivo = time() . "_" . basename($_FILES['capa']['name']);
    $caminho = $pasta . $nomeArquivo;

    // Move o arquivo
    if(move_uploaded_file($_FILES['capa']['tmp_name'], $caminho)){

        // Protege contra SQL Injection simples
        $titulo = $conn->real_escape_string($titulo);
        $autor = $conn->real_escape_string($autor);
        $genero = $conn->real_escape_string($genero);
        $capa = $conn->real_escape_string($caminho);

        // Inserir no banco
        $sql = "INSERT INTO livros (titulo, autor, genero, capa)
                VALUES ('$titulo','$autor','$genero','$capa')";

        if($conn->query($sql)){
            echo "sucesso";
        } else {
            echo "Erro ao adicionar livro no banco: " . $conn->error;
        }

    } else {
        echo "Erro ao enviar a imagem";
    }

} else {
    echo "Nenhuma imagem selecionada ou erro no upload";
}
?>