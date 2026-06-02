<?php

include("../php/conexao.php");

$horarios = [
    "08:00","08:30",
    "09:00","09:30",
    "10:00","10:30",
    "11:00","11:30",
    "12:00","12:30",
    "13:00","13:30",
    "14:00","14:30",
    "15:00","15:30",
    "16:00"
];

$ocupados = [];

$sql = "SELECT hora_agendamento FROM participantes";
$result = $conn->query($sql);

while($row = $result->fetch_assoc()){
    $ocupados[] = substr($row['hora_agendamento'], 0, 5);
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>AgendSaúde | Mutirão de Saúde Comunitária</title>
  <link rel="stylesheet" href="../css/participante.css">
  <script defer src="../js/voluntario.js"></script>

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
</head>
<a href="https://wa.me/5531999999999" 
   class="whatsapp" 
   target="_blank">

   <i class="bi bi-whatsapp"></i>
</a>
<script>
setTimeout(() => {
    const msg = document.querySelector(".mensagem");

    if(msg){
        msg.style.display = "none";
    }
}, 4000);
</script>
<body>
  <!-- HEADER -->
  <header class="banner">
      <!-- LOGO -->
      <a href="../index.php">
        <div class="logo">
          <img src="../img/Logo png.png" alt="Ícone AgendSaúde">
        </div>
       </a>
      <!-- TÍTULO -->
      <div class="titulo">
        <h1>Multirão de saúde comunitária</h1>
        <p>Agendamento & organização</p>
      </div>
  </header>
  <!-- CONTEÚDO PRINCIPAL -->
<main>

<div class="conteudo">

  <!-- FORMULÁRIO -->
  <div class="container">

    <h2>Cadastro de Participante</h2>

    <?php if(isset($_GET['sucesso'])){ ?>

    <div class="mensagem sucesso">
        Participante cadastrado com sucesso!
    </div>

    <?php } ?>

    <?php if(isset($_GET['erro'])){ ?>

    <div class="mensagem erro">
        Erro ao cadastrar participante!
    </div>

    <?php } ?>

    <form action="../php/agendar.php" method="POST">

      <input
        type="text"
        name="nome"
        placeholder="Nome completo"
        required
      >

      <input
        type="text"
        name="identidade"
        placeholder="Identidade"
        required
      >

      <input
        type="text"
        name="cpf"
        id="cpf"
        placeholder="CPF"
        required
        maxlength="11"
      >

      <span id="erroCpf"></span>

      <input
        type="email"
        name="email"
        placeholder="Email"
        required
      >

      <input
        type="tel"
        name="telefone"
        id="telefone"
        placeholder="Telefone"
        required
        maxlength="13"
      >

      <span id="erroTelefone"></span>


      <label>Horário:</label>

<select name="hora_agendamento" required>
    <option value="">Selecione um horário</option>

    <?php foreach($horarios as $hora){ ?>

        <?php if(!in_array($hora, $ocupados)){ ?>

            <option value="<?= $hora ?>">
                <?= $hora ?>
            </option>

        <?php } ?>

    <?php } ?>

</select>

      <label>Atendimento:</label>

      <select name="servico" required>
          <option value="">Selecione</option>
          <option>Aferição de Pressão</option>
          <option>Glicemia</option>
          <option>Palestra</option>
          <option>Vacinação</option>
          <option>Orientação Nutricional</option>
      </select>

      <button type="submit">
  Cadastrar
</button>

<a href="meusAgendamentos.php" class="btn-agendamentos">
  <i class="bi bi-calendar-check"></i>
  Meus Agendamentos
</a>

<a href="../index.php" class="btn-voltar">
  <i class="bi bi-house-fill"></i>
  Voltar ao Início
</a>

</form>

  </div>

  <!-- IMAGEM -->
  <div class="lado-imagem">
    <img src="../img/Aizen.png" alt="Personagem">
  </div>

</div>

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