<?php
include("conexao.php");

$email = $_POST['email'];
$senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

$sql = "UPDATE voluntarios
SET senha = ?
WHERE email = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $senha, $email);

if($stmt->execute()){

    echo "
    <script>
    alert('Senha atualizada com sucesso!');
    window.location='../pages/LoginVoluntario.php';
    </script>
    ";

}else{

    echo "Erro ao atualizar senha";

}
?>