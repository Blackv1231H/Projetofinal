<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>AgendSaúde | Recuperar Senha</title>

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

h2{
    text-align: center;
    margin-bottom: 10px;
}

p{
    text-align: center;
    color: #666;
    margin-bottom: 20px;
}

input{
    width: 100%;
    padding: 14px;
    border: 1px solid #ccc;
    border-radius: 12px;
    margin-bottom: 20px;
    outline: none;
}

button{
    width: 100%;
    padding: 15px;
    border: none;
    border-radius: 12px;
    background: #169c94;
    color: #fff;
    cursor: pointer;
}

button:hover{
    transform: translateY(-2px);
}

/* MENSAGEM DE ERRO */
.erro{
    background: #ffe5e5;
    color: #b30000;
    padding: 12px;
    border-radius: 10px;
    margin-bottom: 15px;
    text-align: center;
    font-weight: 600;
    border: 1px solid #ffb3b3;
}

.voltar{
    text-align: center;
    margin-top: 15px;
}

.voltar a{
    text-decoration: none;
    color: #169c94;
    font-weight: 600;
}
</style>

</head>
<body>

<div class="container">

    <h2>Recuperar Senha</h2>

    <p>Digite seu email para redefinir sua senha</p>

    <!-- 🔴 MENSAGEM DE ERRO -->
    <?php if(isset($_GET['erro'])){ ?>
        <div class="erro">
            Email não encontrado!
        </div>
    <?php } ?>

    <form action="../php/verificarEmail.php" method="POST">

        <input
            type="email"
            name="email"
            placeholder="Digite seu email"
            required
        >

        <button type="submit">
            Continuar
        </button>

    </form>

    <div class="voltar">
        <a href="LoginVoluntario.php">
            <i class="bi bi-arrow-left"></i>
            Voltar ao login
        </a>
    </div>

</div>

</body>
</html>