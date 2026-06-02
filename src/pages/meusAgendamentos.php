<?php
session_start();
include("../php/conexao.php");

$dados = null;

/* BUSCA POR EMAIL */
if(isset($_GET['email']) && !empty($_GET['email'])){

    $email = $_GET['email'];

    $sql = "SELECT * FROM participantes
            WHERE email = ?
            ORDER BY hora_agendamento ASC";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $dados = $stmt->get_result();
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Meus Agendamentos</title>

<link rel="stylesheet" href="../css/voluntario.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
</head>

<body>

<header class="banner">

<a href="../index.php">
<div class="logo">
<img src="../img/Logo png.png">
</div>
</a>

<div class="titulo">
<h1>Meus Agendamentos</h1>
<p>Consulte Seus Horarios</p>
</div>

</header>

<main>

<div class="container">

<h2>Buscar Agendamento</h2>

<form method="GET">

    <input
        type="email"
        name="email"
        placeholder="Digite seu email"
        required
    >

    <button type="submit">
        Buscar
    </button>
<a href="../index.php" class="btn-voltar">
  Voltar ao Início
</a>
</form>

<br>

<?php if($dados && $dados->num_rows > 0){ ?>

    <?php while($row = $dados->fetch_assoc()){ ?>

        <div class="card">

            <h3><?= $row['servico'] ?></h3>

            <p><b>Nome:</b> <?= $row['nome'] ?></p>
            <p><b>Email:</b> <?= $row['email'] ?></p>
            <p><b>Telefone:</b> <?= $row['telefone'] ?></p>

            <p><b>Horário:</b> <?= $row['hora_agendamento'] ?? 'Sem horário' ?></p>

            <p><b>CPF:</b> <?= $row['cpf'] ?></p>

            <p><b>Data fixa:</b> 15/06/2026</p>

            <a
                href="../php/desmarcar.php?id=<?= $row['id'] ?>"
                class="btn-desmarcar"
                onclick="return confirm('Deseja realmente desmarcar este atendimento?')"
            >
                Desmarcar Agendamento
            </a>

        </div>

        <br>

    <?php } ?>

<?php } else { ?>

    <p>Nenhum agendamento encontrado.</p>

<?php } ?>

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

</body>
</html>