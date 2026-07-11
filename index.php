<?php
session_start();
if (!isset($_SESSION['perfil'])) {
    header("Location: login.php");
    exit;
}
$perfil = $_SESSION['perfil'];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Sistema de Locação</title>

<style>
body {
    font-family: Arial, Helvetica, sans-serif;
    background-color: #f4f4f4;
    padding: 40px;
}
h1 {
    text-align: center;
    margin-bottom: 40px;
}
.painel {
    display: flex;
    justify-content: center;
    gap: 25px;
    flex-wrap: wrap;
}
.card {
    background: #ffffff;
    width: 260px;
    border-radius: 8px;
    box-shadow: 0 0 15px rgba(0,0,0,0.1);
    padding: 20px;
}
.card h2 {
    text-align: center;
    margin-bottom: 15px;
    color: #2c7be5;
}
.card a {
    display: block;
    padding: 10px;
    margin: 8px 0;
    text-decoration: none;
    background: #2c7be5;
    color: #fff;
    text-align: center;
    border-radius: 5px;
    font-weight: bold;
}
.card a:hover {
    background: #1a5bb8;
}
.logout {
    margin-top: 30px;
    text-align: center;
}
.logout a {
    background: #dc3545;
    padding: 12px 30px;
    color: #fff;
    text-decoration: none;
    border-radius: 5px;
    font-weight: bold;
}
</style>
</head>

<body>

<h1>Sistema de Locação de Veículos</h1>

<div class="painel">

<?php if (in_array($perfil,['ADMIN','GERENTE'])) { ?>
<div class="card">
<h2>Cadastros</h2>
<a href="clientes.php">Clientes</a>
<a href="funcionario.php">Funcionários</a>
<a href="veiculos.php">Veículos</a>
<?php if ($perfil === 'ADMIN') { ?>
<a href="usuarios.php">Usuários do Sistema</a>
<?php } ?>
</div>
<?php } ?>

<?php if (in_array($perfil,['ADMIN','GERENTE','ATENDENTE'])) { ?>
<div class="card">
<h2>Operações</h2>
<a href="locacao.php">Locação</a>
<a href="devolucao.php">Devolução</a>
</div>
<?php } ?>

<?php if (in_array($perfil,['ADMIN','GERENTE','MECANICO'])) { ?>
<div class="card">
<h2>Manutenção</h2>
<a href="manutencao.php">Manutenção de Veículos</a>
</div>
<?php } ?>

</div>

<div class="logout">
<a href="logout.php">Sair do Sistema</a>
</div>

</body>
</html>
