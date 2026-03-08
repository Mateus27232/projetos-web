<?php
session_start();
include "conexao.php";

$sql = "SELECT * FROM livros";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Site de e-book</title>

<link rel="stylesheet" href="style.css">

<!-- fonte do logo -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Rouge+Script&display=swap" rel="stylesheet">

<!-- fonte do texto -->
<link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@300;400;700&display=swap" rel="stylesheet">

</head>

<?php if(isset($_SESSION['usuario'])){ ?>

<button onclick="abrirLivro()" class="btn-add">
+
</button>

<?php } ?>

<body>

<header>

<div class="container">

<div class="logo">
<a href="index.php">Livry</a>
</div>

<nav>
<ul>
<li><a href="sobre.html">Sobre</a></li>
<li><a href="#">Contato</a></li>
</ul>
</nav>

</div>


<button id="exibicao">
<img id="iconeModo" src="exibicao.png" alt="exibicao">
</button>


<div class="usuario">

<?php if (isset($_SESSION['usuario'])) { ?>

<p>Olá, <?php echo $_SESSION['usuario']; ?>!</p>
<a href="logout.php">Sair</a>

<?php } else { ?>

<button onclick="abrirLogin()" class="btn-login">
<img src="login.png" alt="login">
</button>

<?php } ?>

</div>

</header>



<!-- MENU LATERAL -->

<div class="menu-lateral">

<h3>Gêneros</h3>

<button onclick="filtrar('todos')">Todos</button>
<button onclick="filtrar('fantasia')">Fantasia</button>
<button onclick="filtrar('romance')">Romance</button>
<button onclick="filtrar('terror')">Terror</button>

</div>



<!-- LIVROS -->

<div class="area-livros">

<?php while ($livro = $result->fetch_assoc()) { ?>

<div class="livro" data-genero="<?php echo strtolower($livro['genero']); ?>">

<img src="<?php echo $livro['capa']; ?>" width="150">

<h3><?php echo $livro['titulo']; ?></h3>

<p>Autor: <?php echo $livro['autor']; ?></p>

<p>Gênero: <?php echo $livro['genero']; ?></p>

</div>

<?php } ?>

</div>



<!-- MODAL LOGIN -->

<div id="loginModal" class="modal">

<div class="modal-conteudo">

<span onclick="fecharLogin()" class="fechar">&times;</span>

<h2>Login</h2>

<div id="mensagemLogin"></div>

<form id="formLogin">

<input type="email" name="email" placeholder="Email" required>

<input type="password" name="senha" placeholder="Senha" required>

<button type="submit">Entrar</button>

</form>



<h3>Criar conta</h3>

<form action="cadastro.php" method="POST" class="form-cadastro">

<input type="text" name="nome" placeholder="Nome" required>

<input type="email" name="email" placeholder="Email" required>

<input type="password" name="senha" placeholder="Senha" required>

<button type="submit">Cadastrar</button>

</form>

</div>

</div>



<!-- MODAL LIVRO -->

<div id="livroModal" class="modal">
  <div class="modal-conteudo">
    <span onclick="fecharLivro()" class="fechar">&times;</span>
    <h2>Adicionar Livro</h2>
    <div id="mensagemLivro"></div>

    <form id="formLivro" enctype="multipart/form-data">

      <input type="text" name="titulo" placeholder="Título" required>
      <input type="text" name="autor" placeholder="Autor" required>
      <input type="text" name="genero" placeholder="Gênero" required>

      <!-- Upload de imagem -->
      <input type="file" name="capa" id="inputCapa" accept="image/*" required>

      <!-- Preview da capa -->
      <div id="previewCapa" style="margin:10px 0;">
        <img id="imgPreview" src="" alt="Preview da capa" style="max-width:150px; display:none;">
      </div>

      <button type="submit">Adicionar</button>
    </form>
  </div>
</div>


<script src="script.js"></script>

</body>
</html>