<?php
session_start();
include 'conexao.php';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Login - Sistema de Locação</title>

<style>
    body {
        margin: 0;
        padding: 0;
        font-family: Arial, Helvetica, sans-serif;
        background: linear-gradient(135deg, #2c7be5, #6ea8fe);
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }
    .login-box {
        background: #ffffff;
        width: 100%;
        max-width: 380px;
        padding: 30px;
        border-radius: 8px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    }
    .login-box h2 {
        text-align: center;
        margin-bottom: 25px;
        color: #2c7be5;
    }

    .grupo {
        margin-bottom: 15px;
    }

    label {
        display: block;
        margin-bottom: 5px;
        font-weight: bold;
        color: #555;
    }

    input {
        width: 100%;
        padding: 10px;
        border-radius: 5px;
        border: 1px solid #ccc;
        font-size: 14px;
    }

    input:focus {
        border-color: #2c7be5;
        outline: none;
        box-shadow: 0 0 5px rgba(44,123,229,0.4);
    }

    button {
        width: 100%;
        padding: 12px;
        background: #2c7be5;
        border: none;
        border-radius: 5px;
        color: #fff;
        font-size: 16px;
        font-weight: bold;
        cursor: pointer;
        margin-top: 10px;
    }

    button:hover {
        background: #1a5bb8;
    }

    .erro {
        background: #f8d7da;
        color: #842029;
        padding: 10px;
        border-radius: 5px;
        margin-top: 15px;
        text-align: center;
        font-weight: bold;
    }

    .rodape {
        text-align: center;
        margin-top: 20px;
        font-size: 13px;
        color: #777;
    }
</style>
</head>

<body>

<div class="login-box">
<h2>🔐 Acesso ao Sistema</h2>

<form method="POST">
    <div class="grupo">
        <label>Usuário</label>
        <input type="text" name="usuario" required>
    </div>

    <div class="grupo">
        <label>Senha</label>
        <input type="password" name="senha" required>
    </div>

    <button type="submit">Entrar</button>
</form>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = $_POST['usuario'];
    $senha   = $_POST['senha'];

    $sql = "SELECT * FROM usuario WHERE usuario='$usuario'";
    $res = $conn->query($sql);

    if ($res && $res->num_rows === 1) {
        $u = $res->fetch_assoc();
        if (password_verify($senha, $u['senha'])) {
            $_SESSION['usuario'] = $u['usuario'];
            $_SESSION['perfil']  = $u['perfil'];
            header("Location: index.php");
            exit;
        }
    }
    echo "<div class='erro'>Usuário ou senha inválidos</div>";
}
?>
	<div class="rodape">
        Sistema de Locação de Veículos © <?php echo date('Y'); ?>
    </div>
</div>
</body>
</html>
