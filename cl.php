<?php
include 'conexao.php';
?>

<h2>Cadastro de Cliente</h2>

<form method="POST">

    <label>Nome:</label><br>
    <input type="text" name="nome" required><br><br>

    <label>CPF:</label><br>
    <input type="text" name="cpf" required><br><br>

    <label>RG:</label><br>
    <input type="text" name="rg"><br><br>

    <label>Data de Nascimento:</label><br>
    <input type="date" name="data_nascimento"><br><br>

    <label>Telefone:</label><br>
    <input type="text" name="telefone"><br><br>

    <label>Endereço:</label><br>
    <input type="text" name="endereco"><br><br>

    <label>Bairro:</label><br>
    <input type="text" name="bairro"><br><br>

    <label>Cidade:</label><br>
    <input type="text" name="cidade"><br><br>

    <label>Estado:</label><br>
    <input type="text" name="estado" maxlength="2"><br><br>

    <button type="submit">Cadastrar Cliente</button>
</form>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $sql = "INSERT INTO cliente
        (nome, cpf, rg, data_nascimento, telefone, endereco, bairro, cidade, estado)
        VALUES (
        '{$_POST['nome']}',
        '{$_POST['cpf']}',
        '{$_POST['rg']}',
        '{$_POST['data_nascimento']}',
        '{$_POST['telefone']}',
        '{$_POST['endereco']}',
        '{$_POST['bairro']}',
        '{$_POST['cidade']}',
        '{$_POST['estado']}'
    )";

    if ($conn->query($sql)) {
        echo "<p style='color:green'>Cliente cadastrado com sucesso!</p>";
    } else {
        echo "<p style='color:red'>Erro ao cadastrar cliente</p>";
    }
}
?>
