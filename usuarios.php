<?php
session_start();

/* Apenas ADMIN pode acessar */
if (!isset($_SESSION['perfil']) || $_SESSION['perfil'] !== 'ADMIN') {
    header("Location: index.php");
    exit;
}

include 'conexao.php';

/* =========================
   CRIAR NOVO USUÁRIO
========================= */
if (isset($_POST['criar'])) {

    $usuario = $_POST['usuario'];
    $senha   = password_hash($_POST['senha'], PASSWORD_DEFAULT);
    $perfil  = $_POST['perfil'];

    $check = $conn->query("SELECT id FROM usuario WHERE usuario='$usuario'");

    if ($check->num_rows == 0) {
        $conn->query("
            INSERT INTO usuario (usuario, senha, perfil)
            VALUES ('$usuario','$senha','$perfil')
        ");
        $msg = "✅ Usuário criado com sucesso!";
    } else {
        $msg = "⚠️ Usuário já existe!";
    }
}

/* =========================
   ALTERAR PERFIL
========================= */
if (isset($_POST['alterar_perfil'])) {

    $id_usuario = $_POST['id_usuario'];
    $novo_perfil = $_POST['novo_perfil'];

    $conn->query("
        UPDATE usuario
        SET perfil='$novo_perfil'
        WHERE id='$id_usuario'
    ");

    $msg = "✅ Perfil alterado com sucesso!";
}

/* =========================
   ALTERAR SENHA
========================= */
if (isset($_POST['alterar_senha'])) {

    $id_usuario = $_POST['id_usuario'];
    $nova_senha = password_hash($_POST['nova_senha'], PASSWORD_DEFAULT);

    $conn->query("
        UPDATE usuario
        SET senha='$nova_senha'
        WHERE id='$id_usuario'
    ");

    $msg = "✅ Senha alterada com sucesso!";
}

/* =========================
   LISTAR TODOS OS USUÁRIOS
========================= */
$usuarios = $conn->query("
    SELECT id, usuario, perfil
    FROM usuario
    ORDER BY usuario
");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Administração de Usuários</title>

<style>
body {
    font-family: Arial, Helvetica, sans-serif;
    background:#f4f4f4;
    padding:30px;
}
.container {
    max-width:950px;
    margin:auto;
    background:#fff;
    padding:30px;
    border-radius:8px;
    box-shadow:0 0 15px rgba(0,0,0,0.1);
}
h2 {
    text-align:center;
    margin-bottom:20px;
}
h3 {
    margin-top:30px;
}
table {
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}
th, td {
    border:1px solid #ccc;
    padding:10px;
    text-align:center;
}
th {
    background:#2c7be5;
    color:#fff;
}
input, select {
    padding:6px;
}
.btn {
    padding:6px 12px;
    border:none;
    background:#2c7be5;
    color:#fff;
    cursor:pointer;
    border-radius:4px;
}
.btn-danger {
    background:#dc3545;
}
.msg {
    text-align:center;
    margin-bottom:15px;
    font-weight:bold;
}
.voltar {
    margin-top:20px;
    text-align:center;
}
.voltar a {
    text-decoration:none;
    color:#2c7be5;
    font-weight:bold;
}
</style>
</head>

<body>

<div class="container">
<h2>Administração de Usuários</h2>

<?php if (isset($msg)) echo "<p class='msg'>$msg</p>"; ?>

<!-- =========================
     CRIAR USUÁRIO
========================= -->
<h3>Criar Novo Usuário</h3>
<form method="POST">
    Usuário:
    <input type="text" name="usuario" required>

    Senha:
    <input type="password" name="senha" required>

    Perfil:
    <select name="perfil" required>
        <option value="ADMIN">ADMIN</option>
        <option value="GERENTE">GERENTE</option>
        <option value="ATENDENTE">ATENDENTE</option>
        <option value="MECANICO">MECÂNICO</option>
    </select>

    <button class="btn" name="criar">Criar Usuário</button>
</form>

<!-- =========================
     LISTA DE USUÁRIOS
========================= -->
<h3>Usuários Cadastrados</h3>

<table>
<tr>
    <th>ID</th>
    <th>Usuário</th>
    <th>Perfil Atual</th>
    <th>Alterar Perfil</th>
    <th>Alterar Senha</th>
</tr>

<?php while ($u = $usuarios->fetch_assoc()) { ?>
<tr>
    <td><?= $u['id'] ?></td>
    <td><?= $u['usuario'] ?></td>
    <td><?= $u['perfil'] ?></td>

    <!-- ALTERAR PERFIL -->
    <td>
        <?php if ($u['usuario'] !== $_SESSION['usuario']) { ?>
        <form method="POST">
            <input type="hidden" name="id_usuario" value="<?= $u['id'] ?>">
            <select name="novo_perfil">
                <option value="ADMIN">ADMIN</option>
                <option value="GERENTE">GERENTE</option>
                <option value="ATENDENTE">ATENDENTE</option>
                <option value="MECANICO">MECÂNICO</option>
            </select>
            <button class="btn" name="alterar_perfil">Alterar</button>
        </form>
        <?php } else { ?>
            <i>Não editável</i>
        <?php } ?>
    </td>

    <!-- ALTERAR SENHA -->
    <td>
        <form method="POST">
            <input type="hidden" name="id_usuario" value="<?= $u['id'] ?>">
            <input type="password" name="nova_senha" placeholder="Nova senha" required>
            <button class="btn btn-danger" name="alterar_senha">Trocar</button>
        </form>
    </td>
</tr>
<?php } ?>

</table>

<div class="voltar">
    <a href="index.php">← Voltar ao menu</a>
</div>

</div>

</body>
</html>
