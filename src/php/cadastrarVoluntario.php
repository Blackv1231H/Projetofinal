<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

include("conexao.php");

/* DADOS DO FORM */
$nome = $_POST['nome'];
$identidade = $_POST['identidade'];
$cpf = $_POST['cpf'];
$email = $_POST['email'];
$telefone = $_POST['telefone'];
$data = $_POST['data_nascimento'];
$especialidade = $_POST['especialidade'];
$tipo_conselho = $_POST['tipo_conselho'];
$numero_conselho = $_POST['numero_conselho'];

$status = "Pendente";

/* SENHA CRIPTOGRAFADA */
$senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

/* ==========================================
   FOTO DO VOLUNTÁRIO
========================================== */

$pastaFoto = "../img/voluntarios/";

if (!file_exists($pastaFoto)) {
    mkdir($pastaFoto, 0777, true);
}

$foto = $_FILES['foto']['name'];
$tempFoto = $_FILES['foto']['tmp_name'];

$novoNomeFoto = time() . "_foto_" . basename($foto);

$caminhoFisico = $pastaFoto . $novoNomeFoto;
$caminhoBanco = "img/voluntarios/" . $novoNomeFoto;

if (!move_uploaded_file($tempFoto, $caminhoFisico)) {
    die("Erro ao enviar a foto.");
}

/* ==========================================
   COMPROVANTE DO CONSELHO
========================================== */

$pastaDocumento = "../uploads/conselhos/";

if (!file_exists($pastaDocumento)) {
    mkdir($pastaDocumento, 0777, true);
}

$documento = $_FILES['documento_conselho']['name'];
$tempDocumento = $_FILES['documento_conselho']['tmp_name'];

$novoDocumento = time() . "_conselho_" . basename($documento);

$caminhoDocumento = $pastaDocumento . $novoDocumento;

if (!move_uploaded_file($tempDocumento, $caminhoDocumento)) {
    die("Erro ao enviar o comprovante do conselho.");
}

/* ==========================================
   INSERT
========================================== */

$sql = "INSERT INTO voluntarios (
    foto,
    nome,
    identidade,
    cpf,
    email,
    telefone,
    data_nascimento,
    especialidade,
    tipo_conselho,
    numero_conselho,
    documento_conselho,
    senha,
    status
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Erro SQL: " . $conn->error);
}

$stmt->bind_param(
    "sssssssssssss",
    $caminhoBanco,
    $nome,
    $identidade,
    $cpf,
    $email,
    $telefone,
    $data,
    $especialidade,
    $tipo_conselho,
    $numero_conselho,
    $caminhoDocumento,
    $senha,
    $status
);

if ($stmt->execute()) {

    header("Location: ../pages/voluntario.php?sucesso=1");
    exit();

} else {

    echo "Erro ao cadastrar: " . $stmt->error;
}

$stmt->close();
$conn->close();

?>