const botao = document.getElementById("exibicao");
const icone = document.getElementById("iconeModo");

botao.addEventListener("click", function () {

    document.body.classList.toggle("dark");

    if (document.body.classList.contains("dark")) {
        icone.src = "claro.png";
    } else {
        icone.src = "exibicao.png";
    }
});


function filtrar(genero){

    const livros = document.querySelectorAll(".livro");

    livros.forEach(function(livro){

        const generoLivro = livro.dataset.genero.toLowerCase();

        if(genero === "todos"){
            livro.style.display = "block";
        }

        else if(generoLivro === genero){
            livro.style.display = "block";
        }

        else{
            livro.style.display = "none";
        }

    });

}



// login

function abrirLogin() {
    document.getElementById("loginModal").style.display = "block";
}

function fecharLogin() {
    document.getElementById("loginModal").style.display = "none";
}

const formLogin = document.getElementById("formLogin");

formLogin.addEventListener("submit", function(e){

    e.preventDefault();

    const dados = new FormData(formLogin);

    fetch("Login.php", {
        method: "POST",
        body: dados
    })
    .then(response => response.text())
    .then(resposta => {

        document.getElementById("mensagemLogin").innerHTML = resposta;

        if(resposta === "sucesso"){
            location.reload();
        }

    });

});


document.getElementById("formLogin").addEventListener("submit", function(e){

const email = this.email.value.trim();
const senha = this.senha.value.trim();

if(email === "" || senha === ""){
e.preventDefault();
document.getElementById("mensagemLogin").innerHTML = "Preencha todos os campos";
return;
}

});


document.getElementById("formCadastro").addEventListener("submit", function(e){

const nome = this.nome.value.trim();
const email = this.email.value.trim();
const senha = this.senha.value.trim();

if(nome.length < 3){
alert("Nome muito curto");
e.preventDefault();
return;
}

if(!email.includes("@")){
alert("Email inválido");
e.preventDefault();
return;
}

if(senha.length < 6){
alert("Senha precisa ter no mínimo 6 caracteres");
e.preventDefault();
return;
}

});

// Abrir/fechar modal
function abrirLivro(){ document.getElementById("livroModal").style.display="flex"; }
function fecharLivro(){ document.getElementById("livroModal").style.display="none"; }

// Preview da imagem
const inputCapa = document.getElementById("inputCapa");
const imgPreview = document.getElementById("imgPreview");

inputCapa.addEventListener("change", function(){
  const file = this.files[0];
  if(file){
    const reader = new FileReader();
    reader.onload = function(e){
      imgPreview.src = e.target.result;
      imgPreview.style.display = "block";
    }
    reader.readAsDataURL(file);
  } else {
    imgPreview.src = "";
    imgPreview.style.display = "none";
  }
});

// Enviar formulário com validação
document.getElementById("formLivro").addEventListener("submit", function(e){
  e.preventDefault();

  const titulo = this.titulo.value.trim();
  const autor = this.autor.value.trim();
  const genero = this.genero.value.trim();
  const capaFile = this.capa.files[0];

  if(!capaFile){
    document.getElementById("mensagemLivro").innerHTML = "Selecione uma imagem!";
    return;
  }

  // Validar se é uma imagem
  if(!capaFile.type.startsWith("image/")){
    document.getElementById("mensagemLivro").innerHTML = "Arquivo inválido!";
    return;
  }

  const formData = new FormData();
  formData.append("titulo", titulo);
  formData.append("autor", autor);
  formData.append("genero", genero);
  formData.append("capa", capaFile);

  fetch("adicionar_livro_upload.php", {
    method: "POST",
    body: formData
  })
  .then(res => res.text())
  .then(resposta => {
    document.getElementById("mensagemLivro").innerHTML = resposta;
    if(resposta.trim() === "sucesso"){
      location.reload();
    }
  });
});