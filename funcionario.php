<?php
include 'conexao.php';
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Cadastro de Funcionário</title>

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
        max-width: 650px;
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
        text-transform: uppercase;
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
<h2>Cadastro de Funcionário</h2>

<form method="POST">

    <div class="grupo">
        <label>Nome</label>
        <input type="text" name="nome" required>
    </div>

    <div class="grupo">
        <label>CPF</label>
        <input type="text" name="cpf" id="cpf" maxlength="14"
               placeholder="000.000.000-00" required>
    </div>

    <div class="grupo">
        <label>Cargo</label>
        <select name="cargo" id="cargo" required>
            <option value="">Selecione</option>
            <option value="ATENDENTE">ATENDENTE</option>
            <option value="GERENTE">GERENTE</option>
            <option value="MECANICO">MECÂNICO</option>
            <option value="ESTAGIARIO">ESTAGIÁRIO</option>
        </select>
    </div>

    <div class="grupo">
        <label>Salário</label>
        <input type="text" name="salario" id="salario" readonly>
    </div>

    <div class="grupo">
        <label>Telefone</label>
        <input type="text" name="telefone" id="telefone"
               maxlength="15" placeholder="(XX) XXXXX-XXXX" required>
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
        <label>Data de Admissão</label>
        <input type="date" name="data_admissao" id="data_admissao" required>
    </div>

    <div class="grupo">
        <label>Data de Demissão</label>
        <input type="date" name="data_demissao" id="data_demissao" readonly>
    </div>

    <div class="grupo">
        <label>Email</label>
        <input type="email" name="email" style="text-transform:none" required>
    </div>

    <button class="btn" type="submit">Cadastrar Funcionário</button>
</form>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome  = mb_strtoupper($_POST['nome'], 'UTF-8');
    $cpf   = preg_replace('/\D/', '', $_POST['cpf']);
    $cargo = mb_strtoupper($_POST['cargo'], 'UTF-8');
    $salario = str_replace(['R$', '.', ','], ['', '', '.'], $_POST['salario']);
    $telefone = preg_replace('/\D/', '', $_POST['telefone']);
    $rg = mb_strtoupper($_POST['rg'], 'UTF-8');
    $data_nascimento = $_POST['data_nascimento'];
    $data_admissao   = $_POST['data_admissao'];
    $data_demissao   = $_POST['data_demissao'];
    $email = $_POST['email'];

    $sql = "INSERT INTO funcionario
    (nome, cpf, cargo, salario, telefone, rg, data_nascimento, data_admissao, data_demissao, email)
    VALUES (
    '$nome','$cpf','$cargo','$salario','$telefone','$rg',
    '$data_nascimento','$data_admissao','$data_demissao','$email'
    )";

    if ($conn->query($sql)) {
        echo "<p class='mensagem' style='color:green'>Funcionário cadastrado com sucesso!</p>";
    } else {
        echo "<p class='mensagem' style='color:red'>Erro ao cadastrar funcionário</p>";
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
    let v = this.value.replace(/\D/g,'').substring(0,11);
    v = v.replace(/(\d{3})(\d)/,'$1.$2');
    v = v.replace(/(\d{3})(\d)/,'$1.$2');
    v = v.replace(/(\d{3})(\d{1,2})$/,'$1-$2');
    this.value = v;
});
</script>

<!-- MÁSCARA TELEFONE -->
<script>
document.getElementById('telefone').addEventListener('input', function () {
    let t = this.value.replace(/\D/g,'').substring(0,11);
    if (t.length > 6)
        t = t.replace(/(\d{2})(\d{5})(\d{4})/,'($1) $2-$3');
    else if (t.length > 2)
        t = t.replace(/(\d{2})(\d+)/,'($1) $2');
    this.value = t;
});
</script>

<!-- SALÁRIO + DATA DEMISSÃO (CORRIGIDO) -->
<script>
const cargos = {
    "GERENTE":   { salario: 9000, anos: 10 },
    "MECANICO":  { salario: 4500, anos: 3 },
    "ATENDENTE": { salario: 2500, anos: 3 },
    "ESTAGIARIO":{ salario: 1500, anos: 1 }
};

const cargoEl    = document.getElementById('cargo');
const salarioEl  = document.getElementById('salario');
const admissaoEl = document.getElementById('data_admissao');
const demissaoEl = document.getElementById('data_demissao');

function atualizarDadosFuncionario() {

    if (!cargoEl.value) {
        salarioEl.value = '';
        demissaoEl.value = '';
        return;
    }

    const dados = cargos[cargoEl.value];

    // Salário sempre pelo cargo
    salarioEl.value = "R$ " + dados.salario.toLocaleString('pt-BR', {
        minimumFractionDigits: 2
    });

    // Demissão somente se houver admissão
    if (admissaoEl.value) {
        let data = new Date(admissaoEl.value);
        data.setFullYear(data.getFullYear() + dados.anos);
        demissaoEl.value = data.toISOString().split('T')[0];
    } else {
        demissaoEl.value = '';
    }
}

cargoEl.addEventListener('change', atualizarDadosFuncionario);
admissaoEl.addEventListener('change', atualizarDadosFuncionario);
</script>

</body>
</html>
