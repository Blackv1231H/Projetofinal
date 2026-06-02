<?php
include("conexao.php");

$email = $_POST['email'];

$sql = "SELECT * FROM voluntarios WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();

$resultado = $stmt->get_result();

if($resultado->num_rows > 0){

    header("Location: ../pages/novaSenha.php?email=$email");
    exit();

}else{

    header("Location: ../pages/esqueciSenha.php?erro=1");
    exit();
}
?>