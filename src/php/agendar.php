<?php

include("conexao.php");

$nome = $_POST['nome'];
$identidade = $_POST['identidade'];
$cpf = $_POST['cpf'];
$email = $_POST['email'];
$telefone = $_POST['telefone'];
$hora = $_POST['hora_agendamento'];
$servico = $_POST['servico'];

/* 🔎 VERIFICA SE HORÁRIO JÁ ESTÁ OCUPADO */
$sqlCheck = "SELECT id FROM participantes 
             WHERE hora_agendamento = ?";

$stmtCheck = $conn->prepare($sqlCheck);
$stmtCheck->bind_param("s", $hora);
$stmtCheck->execute();
$result = $stmtCheck->get_result();

if($result->num_rows > 0){

    header("Location: ../pages/participantes.php?erro=horario");
    exit();
}

/* 💾 INSERIR */
$sql = "INSERT INTO participantes
(nome, identidade, cpf, email,
telefone, hora_agendamento, servico)

VALUES (?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "sssssss",
    $nome,
    $identidade,
    $cpf,
    $email,
    $telefone,
    $hora,
    $servico
);

if($stmt->execute()){

    header("Location: ../pages/participantes.php?sucesso=1");
    exit();

}else{

    header("Location: ../pages/participantes.php?erro=1");
    exit();
}
?>