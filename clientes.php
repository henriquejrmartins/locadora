<?php
include 'conexao.php';
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Cadastro de Cliente</title>

<style>
    body {
        margin: 0;
        padding: 0;
        font-family: Arial, Helvetica, sans-serif;
        background: #f2f4f8;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
    }

    .container {
        background: #ffffff;
        padding: 30px 40px;
        width: 100%;
        max-width: 600px;
        border-radius: 8px;
        box-shadow: 0 0 15px rgba(0,0,0,0.1);
    }

    h2 {
        text-align: center;
        margin-bottom: 25px;
        color: #333;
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

    input, select {
        width: 100%;
        padding: 10px;
        border-radius: 5px;
        border: 1px solid #ccc;
        font-size: 14px;
        text-transform: uppercase; /* visual */
    }

    input:focus, select:focus {
        border-color: #2c7be5;
        outline: none;
    }

    .btn {
        width: 100%;
        padding: 12px;
        background: #2c7be5;
        border: none;
        border-radius: 5px;
        color: #fff;
        font-size: 16px;
        cursor: pointer;
        margin-top: 10px;
    }

    .btn:hover {
        background: #1a5bb8;
    }

    .mensagem {
        text-align: center;
        margin-top: 15px;
        font-weight: bold;
    }

    .voltar {
        text-align: center;
        margin-top: 15px;
    }

    .voltar a {
        text-decoration: none;
        color: #2c7be5;
    }
</style>
</head>

<body>

<div class="container">
    <h2>Cadastro de Cliente</h2>

    <form method="POST">

        <div class="grupo">
            <label>Nome</label>
            <input type="text" name="nome" required>
        </div>

        <div class="grupo">
            <label>CPF</label>
            <input type="text" name="cpf" id="cpf"
                   maxlength="14" placeholder="000.000.000-00" required>
        </div>

        <div class="grupo">
            <label>RG</label>
            <input type="text" name="rg">
        </div>

        <div class="grupo">
            <label>Data de Nascimento</label>
            <input type="date" name="data_nascimento">
        </div>
		
		<div class="grupo">
            <label>PROFISSAO</label>
            <input type="text" name="profissao">
        </div>

        <div class="grupo">
            <label>Celular</label>
            <input type="text" name="telefone" id="telefone"
                   maxlength="15" placeholder="(XX) XXXXX-XXXX" required>
        </div>

        <div class="grupo">
            <label>Estado</label>
            <select name="estado" required>
                <option value="">Selecione</option>
                <option value="AC">AC</option>
                <option value="AL">AL</option>
                <option value="AP">AP</option>
                <option value="AM">AM</option>
                <option value="BA">BA</option>
                <option value="CE">CE</option>
                <option value="DF">DF</option>
                <option value="ES">ES</option>
                <option value="GO">GO</option>
                <option value="MA">MA</option>
                <option value="MT">MT</option>
                <option value="MS">MS</option>
                <option value="MG">MG</option>
                <option value="PA">PA</option>
                <option value="PB">PB</option>
                <option value="PR">PR</option>
                <option value="PE">PE</option>
                <option value="PI">PI</option>
                <option value="RJ">RJ</option>
                <option value="RN">RN</option>
                <option value="RS">RS</option>
                <option value="RO">RO</option>
                <option value="RR">RR</option>
                <option value="SC">SC</option>
                <option value="SP">SP</option>
                <option value="SE">SE</option>
                <option value="TO">TO</option>
            </select>
        </div>
		
		<div class="grupo">
            <label>Cidade</label>
            <input type="text" name="cidade">
        </div>

        <div class="grupo">
            <label>Bairro</label>
            <input type="text" name="bairro">
        </div>
		
		<div class="grupo">
            <label>Endereço</label>
            <input type="text" name="endereco">
        </div>
		
        <button class="btn" type="submit">Cadastrar Cliente</button>
    </form>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome     = mb_strtoupper($_POST['nome'], 'UTF-8');
    $cpf      = preg_replace('/\D/', '', $_POST['cpf']);       // só números
    $rg       = mb_strtoupper($_POST['rg'], 'UTF-8');
    $telefone = preg_replace('/\D/', '', $_POST['telefone']);  // só números
    $endereco = mb_strtoupper($_POST['endereco'], 'UTF-8');
    $bairro   = mb_strtoupper($_POST['bairro'], 'UTF-8');
    $cidade   = mb_strtoupper($_POST['cidade'], 'UTF-8');
    $estado   = mb_strtoupper($_POST['estado'], 'UTF-8');
    $data_nascimento = $_POST['data_nascimento'];
	$profissao   = mb_strtoupper($_POST['profissao'], 'UTF-8');

    $sql = "INSERT INTO cliente
        (nome, cpf, rg, data_nascimento, telefone, profissao, endereco, bairro, cidade, estado)
        VALUES (
        '$nome',
        '$cpf',
        '$rg',
        '$data_nascimento',
        '$telefone',
		'$profissao',
        '$endereco',
        '$bairro',
        '$cidade',
        '$estado'
        )";

    if ($conn->query($sql)) {
        echo "<p class='mensagem' style='color:green'>Cliente cadastrado com sucesso!</p>";
    } else {
        echo "<p class='mensagem' style='color:red'>Erro ao cadastrar cliente</p>";
    }
}
?>

    <div class="voltar">
        <a href="index.php">← Voltar ao menu</a>
    </div>
</div>

<!-- MÁSCARA CPF -->
<script>
document.getElementById('cpf').addEventListener('input', function () {
    let cpf = this.value.replace(/\D/g, '');
    cpf = cpf.substring(0, 11);
    cpf = cpf.replace(/(\d{3})(\d)/, '$1.$2');
    cpf = cpf.replace(/(\d{3})(\d)/, '$1.$2');
    cpf = cpf.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
    this.value = cpf;
});
</script>

<!-- MÁSCARA CELULAR -->
<script>
document.getElementById('telefone').addEventListener('input', function () {
    let tel = this.value.replace(/\D/g, '');
    tel = tel.substring(0, 11);

    if (tel.length > 6) {
        tel = tel.replace(/(\d{2})(\d{5})(\d{4})/, '($1) $2-$3');
    } else if (tel.length > 2) {
        tel = tel.replace(/(\d{2})(\d+)/, '($1) $2');
    }

    this.value = tel;
});
</script>

</body>
</html>
