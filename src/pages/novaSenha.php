<?php
$email = $_GET['email'] ?? '';
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>AgendSaúde | Criar Nova Senha</title>

<link rel="stylesheet" href="../css/loginVoluntario.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">

<style>
body{
    background: #f4f4f4;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

.container{
    width: 100%;
    max-width: 450px;
    background: #fff;
    padding: 40px;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    border: 2px solid #1fbf8f;
}

.container h2{
    text-align: center;
    margin-bottom: 15px;
    color: #333;
}

.container p{
    text-align: center;
    color: #666;
    margin-bottom: 25px;
}

input{
    width: 100%;
    padding: 14px;
    border: 1px solid #ccc;
    border-radius: 12px;
    outline: none;
    font-size: 15px;
    margin-bottom: 18px;
}

input:focus{
    border-color: #1fbf8f;
}

button{
    width: 100%;
    padding: 15px;
    border: none;
    border-radius: 12px;
    background: #169c94;
    color: white;
    font-size: 16px;
    cursor: pointer;
    transition: .3s;
}

button:hover{
    transform: translateY(-2px);
}

.voltar{
    text-align: center;
    margin-top: 18px;
}

.voltar a{
    text-decoration: none;
    color: #169c94;
    font-weight: 600;
}

.senha-container{
    position: relative;
}

.senha-container i{
    position: absolute;
    right: 15px;
    top: 16px;
    cursor: pointer;
    color: #666;
}
</style>

</head>
<body>

<div class="container">

    <h2>Criar Nova Senha</h2>

    <p>Digite sua nova senha para acessar sua conta.</p>

    <form action="../php/atualizarSenha.php" method="POST">

        <input
        type="hidden"
        name="email"
        value="<?php echo $email; ?>">

        <div class="senha-container">
            <input
            type="password"
            name="senha"
            id="senha"
            placeholder="Digite a nova senha"
            required>

            <i class="bi bi-eye-fill" id="toggleSenha"></i>
        </div>

        <button type="submit">
            Salvar Nova Senha
        </button>

    </form>

    <div class="voltar">
        <a href="LoginVoluntario.php">
            <i class="bi bi-arrow-left"></i>
            Voltar ao login
        </a>
    </div>

</div>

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