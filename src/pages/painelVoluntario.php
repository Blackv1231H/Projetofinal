<?php
session_start();
include("../php/conexao.php");

/* LOGIN */
if(!isset($_SESSION['voluntario_id'])){
    header("Location: LoginVoluntario.php");
    exit();
}

$id = $_SESSION['voluntario_id'];

/* UPDATE */
if(isset($_POST['atualizar'])){

    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $telefone = $_POST['telefone'];
    $especialidade = $_POST['especialidade'];
    $cpf = $_POST['cpf'];
    $tipo_conselho = $_POST['tipo_conselho'];
    $numero_conselho = $_POST['numero_conselho'];

    $foto = $_POST['foto_atual'] ?? '';

    if(!empty($_FILES['foto']['name'])){

      $pasta = "../img/voluntarios/";

if(!is_dir($pasta)){
    mkdir($pasta, 0777, true);
}

$nomeFoto = time() . "_" .
preg_replace("/[^a-zA-Z0-9._-]/", "", $_FILES['foto']['name']);

$caminhoFisico = $pasta . $nomeFoto;

if(move_uploaded_file($_FILES['foto']['tmp_name'], $caminhoFisico)){
  $foto = "img/voluntarios/" . $nomeFoto;
}
  }

  $sqlUpdate = "UPDATE voluntarios
  SET nome=?,
      email=?,
      telefone=?,
      especialidade=?,
      cpf=?,
      tipo_conselho=?,
      numero_conselho=?,
      foto=?
  WHERE id=?";
  
  $stmtUpdate = $conn->prepare($sqlUpdate);
  
  $stmtUpdate->bind_param(
      "ssssssssi",
      $nome,
      $email,
      $telefone,
      $especialidade,
      $cpf,
      $tipo_conselho,
      $numero_conselho,
      $foto,
      $id
  );

    $stmtUpdate->execute();

    header("Location: painelVoluntario.php");
    exit();
}

/* SELECT */
$sql = "SELECT * FROM voluntarios WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i",$id);
$stmt->execute();
$voluntario = $stmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Painel do Voluntário</title>

<link rel="stylesheet" href="../css/voluntario.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">

<!-- FONTE PADRÃO -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
*{
  font-family: 'Poppins', sans-serif;
}

body{
  background:#f4f4f4;
  margin:0;
}

.banner{
  width:100%;
  min-height:100px;

  background:#dcffeb;
  border-bottom:2px solid #c6efd9;

  display:grid;
  grid-template-columns:250px 1fr 250px;

  align-items:center;

  padding:15px 30px;
}

.logo{
  display:flex;
  align-items:center;
  justify-content:flex-start;
}

.logo img{
  height:65px;
  width:auto;
  display:block;
}

.titulo{
  text-align:center;
}

.titulo h1{
  margin:0;
  font-size:clamp(1.4rem,3vw,2.2rem);
  color:#374151;
}

.titulo p{
  margin:0;
  font-size:clamp(.9rem,2vw,1.3rem);
  color:#4b5563;
}

/* PAINEL */
.painel{
  max-width:950px;
  margin:40px auto;
  background:#fff;
  border-radius:20px;
  padding:30px;
  box-shadow:0 5px 20px rgba(0,0,0,0.08);
}

/* TOPO */
.topo{
  display:flex;
  justify-content:space-between;
  align-items:center;
  flex-wrap:wrap;
  gap:20px;
}

.perfil{
  display:flex;
  align-items:center;
  gap:20px;
}

.perfil img{
  width:110px;
  height:110px;
  border-radius:50%;
  object-fit:cover;
  border:4px solid #1fbf8f;
}

.info h2{
  margin:0;
  color:#0d9488;
}

.info p{
  margin:3px 0;
  color:#555;
}

/* BOTÃO SAIR */
.btn-sair{
  background:#dc2626;
  color:#fff;
  padding:10px 18px;
  border-radius:10px;
  text-decoration:none;
  font-weight:600;
}

.btn-sair:hover{
  background:#b91c1c;
}

/* CARDS */
.cards{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
  gap:20px;
  margin-top:30px;
}

.card-painel{
  background:#f8fafc;
  border-left:5px solid #1fbf8f;
  padding:18px;
  border-radius:15px;
}

.card-painel h3{
  margin:0 0 8px 0;
  color:#0d9488;
}

/* FORM */
h2{
  margin-top:40px;
  color:#0d9488;
  text-align:center;
}

.form-edit{
  max-width:500px;
  margin:20px auto 0 auto;
  display:flex;
  flex-direction:column;
  gap:10px;
}

.form-edit input{
  padding:10px;
  border-radius:10px;
  border:1px solid #ccc;
  outline:none;
}

.form-edit input:focus{
  border-color:#0d9488;
}

.form-edit button{
  padding:12px;
  background:#0d9488;
  color:#fff;
  border:none;
  border-radius:10px;
  cursor:pointer;
  font-weight:600;
}

.form-edit button:hover{
  background:#0f766e;
}

/* FOOTER */
.footer{
  background:#dcffeb;
  border-top:2px solid #c6efd9;
  text-align:center;
  padding:15px;
  margin-top:40px;
}

.redes i{
  font-size:20px;
  margin:0 5px;
  cursor:pointer;
}

/* RESPONSIVO */
@media(max-width:768px){
  .topo{
    flex-direction:column;
    align-items:center;
    text-align:center;
  }

  .perfil{
    flex-direction:column;
  }
}
</style>

</head>

<body>

<header class="banner">

<a href="../index.php" class="logo">
  <img src="../img/Logo png.png">
</a>

<div class="titulo">
  <h1>Painel do Voluntário</h1>
  <p>Área do voluntário</p>
</div>

</header>

<main>

<div class="painel">

<div class="topo">

<div class="perfil">

<img
    src="/Projeto_integrador/src/<?php echo trim($voluntario['foto']); ?>?v=<?php echo time(); ?>"
    alt=""
    width="110"
    height="110"
    style="border-radius:50%;border:4px solid #1fbf8f;object-fit:cover;"
>

<div class="info">
    <h2><?php echo $voluntario['nome']; ?></h2>
    <p><i class="bi bi-envelope"></i> <?php echo $voluntario['email']; ?></p>
    <p><i class="bi bi-heart-pulse"></i> <?php echo $voluntario['especialidade']; ?></p>
</div>

</div>

<a href="../php/logoutVoluntario.php" class="btn-sair">
<i class="bi bi-box-arrow-right"></i> Sair
</a>

</div>

<div class="cards">

<div class="card-painel">
<h3>CPF</h3>
<p><?php echo $voluntario['cpf']; ?></p>
</div>

<div class="card-painel">
<h3>Telefone</h3>
<p><?php echo $voluntario['telefone']; ?></p>
</div>

<div class="card-painel">
    <h3>Tipo do Conselho</h3>
    <p>
        <?php echo $voluntario['tipo_conselho']; ?>
    </p>
</div>
<div class="card-painel">
    <h3>Numero do Conselho</h3>
    <p>
        <?php echo $voluntario['numero_conselho']; ?>
    </p>
</div>

<div class="card-painel">
    <h3>Especialidade</h3>
    <p>
        <?php echo $voluntario['especialidade']; ?>
    </p>
</div>

<div class="card-painel">
<h3>Nascimento</h3>
<p><?php echo date('d/m/Y', strtotime($voluntario['data_nascimento'])); ?></p>
</div>

</div>

<h2>Editar informações</h2>

<form method="POST" enctype="multipart/form-data" class="form-edit">

<input type="text" name="nome" placeholder="nome" value="<?php echo $voluntario['nome']; ?>">
<input type="email" name="email" placeholder="email" value="<?php echo $voluntario['email']; ?>">
<input type="text" name="telefone" placeholder="telefone" value="<?php echo $voluntario['telefone']; ?>">
<input type="text" name="especialidade" placeholder="especialidade" value="<?php echo $voluntario['especialidade'];?>">
<input type="text" name="cpf" placeholder="CPF" value="<?php echo $voluntario['cpf']; ?>">
<input type="text" name="numero_conselho"
placeholder="Numero Do Conselho"  value="<?php echo $voluntario['numero_conselho']; ?>">

<input type="hidden" name="foto_atual" value="<?php echo $voluntario['foto']; ?>">

<label>Foto de perfil</label>
<input type="file" name="foto">

<button type="submit" name="atualizar">Salvar alterações</button>

</form>

</div>

</main>

<footer class="footer">

<p>Siga-nos nas redes sociais</p>

<div class="redes">
<i class="bi bi-facebook"></i>
<i class="bi bi-instagram"></i>
</div>

<span>© 2026 AgendSaúde</span>

</footer>

</body>
</html>