<?php
$erro = $_GET['erro'] ?? null;
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>AgendSaúde | Login do Voluntário</title>

<link rel="stylesheet" href="../css/loginVoluntario.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
</head>

<body>

<header class="banner">

  <a href="../index.php">
    <div class="logo">
      <img src="../img/Logo png.png" alt="Ícone AgendSaúde">
    </div>
  </a>

  <div class="titulo">
    <h1>Mutirão de Saúde Comunitária</h1>
    <p>Agendamento & Organização</p>
  </div>

</header>

<a href="https://wa.me/5531999999999" class="whatsapp" target="_blank">
  <i class="bi bi-whatsapp"></i>
</a>

<main>

<div class="container">

  <h2>Login do Voluntário</h2>

  <?php if($erro){ ?>
    <div class="mensagem erro">
      <?php
        if($erro == "email") echo "Email não encontrado!";
        if($erro == "senha") echo "Senha incorreta!";
      ?>
    </div>
  <?php } ?>

  <form action="../php/loginVoluntario.php" method="POST">

    <input type="email" name="email" placeholder="Digite seu email" required>

    <div class="senha-container">
      <input type="password" name="senha" id="senha" placeholder="Digite sua senha" required>
      <i class="bi bi-eye-fill" id="toggleSenha"></i>
    </div>

    <button type="submit">Entrar</button>

<a href="../index.php" class="btn-voltar">
  Voltar ao Início
</a>
    
    <p class="esqueci-senha">
      <a href="esqueciSenha.php">Esqueci minha senha</a>
    </p>

  </form>

  <p style="text-align:center; margin-top:15px;">
    Ainda não é voluntário?
    <a href="voluntario.php">Cadastrar-se</a>
  </p>

</div>

</main>

<footer class="footer">

<p>Siga-nos nas redes sociais</p>

<div class="redes">
  <i class="bi bi-facebook"></i>

  <a href="https://www.instagram.com/agendsaudeunidade/" target="_blank">
    <i class="bi bi-instagram"></i>
  </a>
</div>

<span>© 2026 AgendSaúde</span>

</footer>

<script>
const senha = document.getElementById("senha");
const toggle = document.getElementById("toggleSenha");

toggle.addEventListener("click", () => {
  if(senha.type === "password"){
    senha.type = "text";
    toggle.classList.replace("bi-eye-fill","bi-eye-slash-fill");
  } else {
    senha.type = "password";
    toggle.classList.replace("bi-eye-slash-fill","bi-eye-fill");
  }
});
</script>

</body>
</html>