<?php
session_start();
include("conexao.php");

/* PEGAR DADOS */
$email = $_POST['email'] ?? '';
$senha = $_POST['senha'] ?? '';

/* VERIFICA EMAIL */
$sql = "SELECT * FROM voluntarios WHERE email = ?";

$stmt = $conn->prepare($sql);

if(!$stmt){
    die("Erro SQL: " . $conn->error);
}

$stmt->bind_param("s", $email);
$stmt->execute();

$result = $stmt->get_result();

/* SE EXISTIR */
if($result->num_rows > 0){

    $voluntario = $result->fetch_assoc();

    /* VERIFICA SENHA */
    if(password_verify($senha, $voluntario['senha'])){

        /* SESSÃO */
        $_SESSION['voluntario_id'] = $voluntario['id'];
        $_SESSION['voluntario_nome'] = $voluntario['nome'];
        $_SESSION['voluntario_email'] = $voluntario['email'];

        header("Location: ../pages/painelVoluntario.php");
        exit();

    } else {

        header("Location: ../pages/LoginVoluntario.php?erro=senha");
        exit();
    }

} else {

    header("Location: ../pages/LoginVoluntario.php?erro=email");
    exit();
}

$stmt->close();
$conn->close();
?>