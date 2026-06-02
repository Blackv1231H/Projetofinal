<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>AgendSaúde | Cadastro de Voluntário</title>

  <link rel="stylesheet" href="../css/voluntario.css">
  <script defer src="../js/voluntario.js"></script>

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
</head>

<body>

  <script>
    setTimeout(() => {
      const msg = document.querySelector(".mensagem");

      if (msg) {
        msg.style.display = "none";
      }
    }, 4000);
  </script>

  <!-- HEADER -->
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

  <!-- WHATSAPP -->
  <a href="https://wa.me/5531999999999" class="whatsapp" target="_blank">

    <i class="bi bi-whatsapp"></i>

  </a>

  <!-- CONTEÚDO -->
<main>

<div class="conteudo">

  <!-- FORMULÁRIO -->
  <div class="container">

    <h2>Cadastro de Voluntário</h2>

    <?php if (isset($_GET['sucesso'])) { ?>

      <div class="mensagem sucesso">
        Voluntário cadastrado com sucesso!
      </div>

    <?php } ?>

    <?php if (isset($_GET['erro'])) { ?>

      <div class="mensagem erro">
        Erro ao cadastrar voluntário!
      </div>

    <?php } ?>

    <form action="../php/cadastrarVoluntario.php" method="POST" enctype="multipart/form-data">

      <!-- FOTO -->
      <label>Foto:</label>

      <input 
        type="file" 
        name="foto" 
        accept="image/*" 
        onchange="previewFoto(event)" 
        required
      >

      <img
    id="preview"
    src=""
    alt="Pré-visualização"
    style="display:none;max-width:150px;"
>

      <!-- DADOS -->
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
        maxlength="14" 
        required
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
        maxlength="15" 
        required
      >

      <span id="erroTelefone"></span>
      
      <label>Data De Nascimento:</label>
      
      <input 
        type="date" 
        name="data_nascimento"
        required
      >

      <!-- ESPECIALIDADE -->
      <label>Especialidade:</label>

<select name="especialidade" id="especialidade" required>
    <option value="">Selecione</option>
    <option value="Medico">Médico(a)</option>
    <option value="Enfermeiro">Enfermeiro(a)</option>
    <option value="Tecnico de Enfermagem">Técnico(a) de Enfermagem</option>
    <option value="Dentista">Dentista</option>
    <option value="Farmaceutico">Farmacêutico(a)</option>
    <option value="Fisioterapeuta">Fisioterapeuta</option>
    <option value="Nutricionista">Nutricionista</option>
    <option value="Psicologo">Psicólogo(a)</option>
    <option value="Agente de Saúde">Agente de Saúde</option>
    <option value="Estudante">Estudante</option>
</select>

<div id="campoMatricula" style="display:none; margin-top:10px;">
    <input
        type="text"
        name="matricula"
        id="matricula"
        placeholder="Número da matrícula (obrigatório para estudante)"
    >
</div>

      <label>Conselho Profissional</label>

      <select name="tipo_conselho" id="tipo_conselho" required>
    <option value="">Selecione</option>
    <option value="CRM" required>CRM</option>
    <option value="COREN"required>COREN</option>
    <option value="CRO"required>CRO</option>
    <option value="CRF"required>CRF</option>
    <option value="CREFITO"required>CREFITO</option>
    <option value="CRN"required>CRN</option>
    <option value="CRP"required>CRP</option>
    <option value="RA"required>RA</option>
    <option value="Carteira de identificação oficial"required>Carteira de identificação oficial</option>
  </select>

<input
    type="text"
    name="numero_conselho"
    placeholder="Número do Conselho"
    required
>

<label>Comprovante do Conselho</label>

<input
    type="file"
    name="documento_conselho"
    accept=".pdf,.jpg,.jpeg,.png"
    required
>

      <input 
        type="password" 
        name="senha" 
        placeholder="Crie uma senha" 
        required
      >

      <button type="submit">
        Cadastrar
      </button>

<a href="../index.php" class="btn-voltar">
  Voltar ao Início
</a>

    </form>

    <!-- LOGIN -->
    <p class="login-link">
      Já é voluntário?
      <a href="LoginVoluntario.php">
        Fazer Login
      </a>
    </p>

  </div>

  <!-- IMAGEM -->
  <div class="lado-imagem">

    <img 
      src="../img/Levi.png" 
      alt="Equipe médica"
    >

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

    <span>
      © 2026 AgendSaúde
    </span>

  </footer>

</body>

</html>