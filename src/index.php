<?php
include("php/conexao.php");

$sql = "SELECT * FROM comentarios
ORDER BY id DESC";

$comentarios = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>AgendSaúde | Multirão de Saúde Comunitária</title>

  <!-- FONTE IGUAL VISUAL MODERNO (PADRÃO LOGO CLEAN) -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="css/style.css">
  <script defer src="js/script.js"></script>

  <link rel="stylesheet"
  href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">

  <!-- FORÇA FONTE GLOBAL -->
  <style>
    *{
      font-family: 'Poppins', sans-serif;
    }
  </style>

</head>

<body>

<!-- BOTÃO WHATSAPP -->
<a href="https://wa.me/5531999999999"
class="whatsapp"
target="_blank">

<i class="bi bi-whatsapp"></i>

</a>

<!-- HEADER -->
<header class="banner">

  <a href="index.php">
    <div class="logo">
      <img src="img/Logo png.png"
      alt="Ícone AgendSaúde">
    </div>
  </a>

  <div class="titulo">
    <h1>Multirão de Saúde Comunitária</h1>
    <p>Agendamento & Organização</p>
  </div>

</header>

<!-- MAIN -->
<main>

<section class="carousel">



    <div class="carousel-container">

        <div class="carousel-track">

            <div class="card-foto">
                <img src="img/feira1.png" alt="">
            </div>

            <div class="card-foto">
                <img src="img/feira2.png" alt="">
            </div>

            <div class="card-foto">
                <img src="img/feira3.png" alt="">
            </div>

            <div class="card-foto">
                <img src="img/feira4.png" alt="">
            </div>

            <div class="card-foto">
                <img src="img/feira5.png" alt="">
            </div>

            <div class="card-foto">
                <img src="img/feira6.png" alt="">
            </div>

            <div class="card-foto">
                <img src="img/feira7.png" alt="">
            </div>

            <div class="card-foto">
                <img src="img/feira8.png" alt="">
            </div>

        </div>

    </div>


</section>

<!-- DESCRIÇÃO -->
<section class="descricao">

<h2>Descrição</h2>

<div class="evento-info">

  <div class="evento-item">
    <i class="bi bi-calendar-event"></i>
    <span><strong>Data:</strong> 15 de Junho de 2026 • Segunda-feira</span>
  </div>

  <div class="evento-item">
    <i class="bi bi-clock"></i>
    <span><strong>Horário:</strong> 08:00 às 16:00</span>
  </div>

  <div class="evento-item">
    <i class="bi bi-geo-alt-fill"></i>
    <span><strong>Local:</strong> Paróquia São Gonçalo - Contagem/MG</span>
  </div>

</div>

<br>

<p>
  O <strong>AgendSaúde</strong> é uma iniciativa voltada à organização e ao fortalecimento dos mutirões de saúde comunitária.
</p>

<br>

<p>
  A plataforma facilita o agendamento e amplia o acesso aos serviços de saúde.
</p>

<br>

<p>
  Promovemos inclusão, eficiência e atendimento humanizado.
</p>

</section>

<!-- AÇÕES -->
<section class="acoes">

<article class="card">

<i class="bi bi-person-plus"></i>

<h3>Participe como voluntário</h3>

<p>Inscreva-se como enfermeiro ou agente comunitário.</p>

<a href="./pages/voluntario.php">
<button>Quero ser voluntário</button>
</a>

</article>

<article class="card">

<i class="bi bi-person-lock"></i>

<h3>Login do Voluntário</h3>

<p>Acesse seu painel.</p>

<a href="./pages/loginVoluntario.php">
<button>Fazer Login</button>
</a>

</article>

<article class="card destaque">

<i class="bi bi-calendar-check"></i>

<h3>Agende seu atendimento</h3>

<p>Escolha seu horário.</p>

<a href="./pages/participantes.php">
<button>Agendar</button>
</a>

</article>

<article class="card">

<i class="bi bi-calendar-week"></i>

<h3>Meus Agendamentos</h3>

<p>Veja seus horários.</p>

<a href="./pages/meusAgendamentos.php">
<button>Ver Agendamentos</button>
</a>

</article>

</section>

<!-- MAPA -->
<section class="mapa">

<h2>Mapa</h2>

<iframe
src="https://www.google.com/maps?q=Paróquia+São+Gonçalo+Contagem+MG&output=embed"
loading="lazy">
</iframe>

</section>

<!-- COMENTÁRIOS -->
<section class="comentarios">

<h2>Comentários</h2>

<form action="php/comentario.php" method="POST">

<textarea name="mensagem" placeholder="Deixe seu comentário..." required></textarea>

<button type="submit">Enviar</button>

</form>

<div class="lista-comentarios">

<?php while($row = $comentarios->fetch_assoc()){ ?>

<article class="comentario">

<div class="comentario-conteudo">

<i class="bi bi-person-circle"></i>

<p><?= htmlspecialchars($row['mensagem']) ?></p>

</div>

</article>

<?php } ?>

</div>

</section>

</main>

<!-- FOOTER -->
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

</body>
</html>