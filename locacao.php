<?php
include 'conexao.php';

session_start();
if (!in_array($_SESSION['perfil'], ['ADMIN','GERENTE','ATENDENTE'])) {
    header("Location: index.php");
    exit;
}


/* Atendentes */
$funcionarios = $conn->query("
    SELECT id, nome FROM funcionario
    WHERE cargo = 'ATENDENTE'
");

/* Clientes */
$clientes = $conn->query("
    SELECT id, nome FROM cliente
");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Locação de Veículo</title>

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
        max-width: 800px;
        border-radius: 8px;
        box-shadow: 0 0 15px rgba(0,0,0,0.1);
    }

    h2 {
        text-align: center;
        margin-bottom: 25px;
    }

    .grupo {
        margin-bottom: 15px;
    }

    label {
        font-weight: bold;
        display: block;
        margin-bottom: 5px;
    }

    input, select {
        width: 100%;
        padding: 10px;
        border-radius: 5px;
        border: 1px solid #ccc;
        text-transform: uppercase;
    }

    .btn {
        width: 100%;
        padding: 12px;
        background: #2c7be5;
        border: none;
        color: #fff;
        font-size: 16px;
        cursor: pointer;
        margin-top: 15px;
    }

    .simulacao {
        background: #f8f9fa;
        border: 1px solid #ccc;
        border-radius: 5px;
        padding: 10px;
        font-size: 14px;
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
<h2>Locação de Veículo</h2>

<form method="POST">

    <!-- FUNCIONÁRIO -->
    <div class="grupo">
        <label>Atendente</label>
        <select name="id_funcionario" required>
            <option value="">Selecione</option>
            <?php while ($f = $funcionarios->fetch_assoc()) { ?>
                <option value="<?= $f['id'] ?>">
                    <?= $f['id'] ?> - <?= $f['nome'] ?>
                </option>
            <?php } ?>
        </select>
    </div>

    <!-- CLIENTE -->
    <div class="grupo">
        <label>Cliente</label>
        <select name="id_cliente" required>
            <option value="">Selecione</option>
            <?php while ($c = $clientes->fetch_assoc()) { ?>
                <option value="<?= $c['id'] ?>">
                    <?= $c['id'] ?> - <?= $c['nome'] ?>
                </option>
            <?php } ?>
        </select>
    </div>

    <!-- TIPO -->
    <div class="grupo">
        <label>Tipo de Veículo</label>
        <select name="tipo" id="tipo" required>
            <option value="">Selecione</option>
            <option value="1">1 - POPULAR</option>
            <option value="2">2 - SUV</option>
            <option value="3">3 - MINIVAN</option>
            <option value="4">4 - PICK-UP</option>
            <option value="5">5 - LUXO</option>
        </select>
    </div>

    <!-- VEÍCULO -->
    <div class="grupo">
        <label>Veículo Disponível</label>
        <select name="id_veiculo" id="veiculo" required>
            <option value="">Selecione o tipo</option>
        </select>
    </div>

    <!-- DATAS -->
    <div class="grupo">
        <label>Data Início</label>
        <input type="date" name="data_inicio" id="inicio" required>
    </div>

    <div class="grupo">
        <label>Data Fim</label>
        <input type="date" name="data_fim" id="fim" required>
    </div>

    <!-- VALOR -->
    <div class="grupo">
        <label>Valor Total</label>
        <input type="text" name="valor_total" id="valor_total" readonly>
    </div>

    <!-- PAGAMENTO -->
    <div class="grupo">
        <label>Forma de Pagamento</label>
        <select name="forma_pagamento" id="pagamento" required>
            <option value="">Selecione</option>
            <option value="DINHEIRO">DINHEIRO (–5%)</option>
            <option value="PIX">PIX (–3%)</option>
            <option value="CARTAO_AVISTA">CARTÃO À VISTA (+2%)</option>
            <option value="CARTAO_PARCELADO">CARTÃO PARCELADO (+5%)</option>
        </select>
    </div>

    <!-- SIMULAÇÃO -->
    <div class="grupo">
        <label>Simulação do Pagamento</label>
        <div id="simulacao" class="simulacao">
            Selecione o tipo, datas e a forma de pagamento.
        </div>
    </div>

    <button class="btn" type="submit">Efetivar Locação</button>
</form>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id_funcionario = $_POST['id_funcionario'];
    $id_cliente     = $_POST['id_cliente'];
    $id_veiculo     = $_POST['id_veiculo'];
    $data_inicio    = $_POST['data_inicio'];
    $data_fim       = $_POST['data_fim'];
    $forma          = $_POST['forma_pagamento'];
    $valor_total    = str_replace(['R$', '.', ','], ['', '', '.'], $_POST['valor_total']);

    $conn->query("
        INSERT INTO locacao
        (id_cliente, id_funcionario, id_veiculo, data_inicio, data_fim, valor_total, forma_pagamento)
        VALUES
        ('$id_cliente','$id_funcionario','$id_veiculo',
         '$data_inicio','$data_fim','$valor_total','$forma')
    ");

    $conn->query("
        UPDATE veiculo SET status='LOCADO'
        WHERE id='$id_veiculo'
    ");

    echo "<p style='color:green;text-align:center'>
        Locação registrada com sucesso!
    </p>";
}
?>

<div class="voltar">
    <a href="index.php">← Voltar ao menu</a>
</div>
</div>

<!-- SCRIPT -->
<script>
const diarias = {
    1: 132.02,
    2: 165.45,
    3: 206.28,
    4: 268.95,
    5: 398.48
};

/* Buscar veículos por tipo */
document.getElementById('tipo').addEventListener('change', function () {
    fetch('buscar_veiculos.php?tipo=' + this.value)
        .then(r => r.text())
        .then(d => document.getElementById('veiculo').innerHTML = d);
});

/* Calcular + Simular */
function calcular() {
    const tipo = document.getElementById('tipo').value;
    const inicio = document.getElementById('inicio').value;
    const fim = document.getElementById('fim').value;
    const pagamento = document.getElementById('pagamento').value;
    const simulacao = document.getElementById('simulacao');

    if (!tipo || !inicio || !fim) {
        simulacao.innerHTML = "Preencha tipo e datas.";
        return;
    }

    const d1 = new Date(inicio);
    const d2 = new Date(fim);
    const dias = (d2 - d1) / (1000 * 60 * 60 * 24);

    if (dias <= 0) {
        simulacao.innerHTML = "Data final deve ser maior que a inicial.";
        return;
    }

    let base = dias * diarias[tipo];
    let final = base;
    let texto = "Sem ajuste";

    if (pagamento === 'DINHEIRO') {
        final = base * 0.95;
        texto = "Desconto de 5% (Dinheiro)";
    }
    if (pagamento === 'PIX') {
        final = base * 0.97;
        texto = "Desconto de 3% (PIX)";
    }
    if (pagamento === 'CARTAO_AVISTA') {
        final = base * 1.02;
        texto = "Acréscimo de 2% (Cartão à vista)";
    }
    if (pagamento === 'CARTAO_PARCELADO') {
        final = base * 1.05;
        texto = "Acréscimo de 5% (Cartão parcelado)";
    }

    document.getElementById('valor_total').value =
        "R$ " + final.toLocaleString('pt-BR', { minimumFractionDigits: 2 });

    simulacao.innerHTML = `
        <strong>Dias:</strong> ${dias}<br>
        <strong>Valor base:</strong> R$ ${base.toLocaleString('pt-BR',{minimumFractionDigits:2})}<br>
        <strong>${texto}</strong><br>
        <strong>Valor final:</strong>
        <span style="color:green;font-size:16px">
            R$ ${final.toLocaleString('pt-BR',{minimumFractionDigits:2})}
        </span>
    `;
}

['tipo','inicio','fim','pagamento'].forEach(id => {
    document.getElementById(id).addEventListener('change', calcular);
});
</script>

</body>
</html>
