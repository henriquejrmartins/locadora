<?php
include 'conexao.php';
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Cadastro de Veículo</title>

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
<h2>Cadastro de Veículo</h2>

<form method="POST">

	<div class="grupo">
        <label>Marca</label>
        <input type="text" name="marca" required>
    </div>
	
    <div class="grupo">
        <label>Modelo</label>
        <input type="text" name="modelo" required>
    </div>

	<div class="grupo">
		<label>Ano de Fabricação</label>
		<input type="number" name="ano_fabricacao" minlength="4" maxlength="4" required>
    </div>

    <div class="grupo">
        <label>Ano do Modelo</label>
        <input type="number" name="ano_modelo" minlength="4" maxlength="4" required>
    </div>

    <div class="grupo">
        <label>Placa</label>
        <input type="text" name="placa" required>
    </div>
	
	 <div class="grupo">
        <label>KM Atual</label>
        <input type="number" name="km_atual" id="km_atual" required>
    </div>

    <div class="grupo">
        <label>KM Final</label>
        <input type="number" name="km_final" id="km_final" readonly>
    </div>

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

    <div class="grupo">
        <label>Valor da Diária</label>
        <input type="text" name="valor_diaria" id="valor_diaria" readonly>
    </div>
	
	<div class="grupo">
        <label>Cor</label>
        <input type="text" name="cor" required>
    </div>


    <div class="grupo">
        <label>Status</label>
        <select name="status" required>
            <option value="DISPONIVEL" selected>DISPONÍVEL</option>
        </select>
    </div>

	<button class="btn" type="submit">Cadastrar Veículo</button>
</form>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $modelo = mb_strtoupper($_POST['modelo'], 'UTF-8');
    $marca  = mb_strtoupper($_POST['marca'], 'UTF-8');
    $placa  = mb_strtoupper($_POST['placa'], 'UTF-8');
    $tipo   = $_POST['tipo'];
    $status = 'DISPONIVEL';

    $valor_diaria = str_replace(['R$', '.', ','], ['', '', '.'], $_POST['valor_diaria']);

    $km_atual = $_POST['km_atual'];
    $km_final = $km_atual;

    $ano_fabricacao = $_POST['ano_fabricacao'];
    $ano_modelo     = $_POST['ano_modelo'];
    $cor            = mb_strtoupper($_POST['cor'], 'UTF-8');

    $sql = "INSERT INTO veiculo
    (modelo, marca, placa, tipo, valor_diaria, status, km_atual, km_final, ano_fabricacao, ano_modelo, cor)
    VALUES (
    '$modelo','$marca','$placa','$tipo','$valor_diaria','$status',
    '$km_atual','$km_final','$ano_fabricacao','$ano_modelo','$cor'
    )";

    if ($conn->query($sql)) {
        echo "<p class='mensagem' style='color:green'>Veículo cadastrado com sucesso!</p>";
    } else {
        echo "<p class='mensagem' style='color:red'>Erro ao cadastrar veículo</p>";
    }
}
?>

<div class="voltar">
    <a href="index.php">← Voltar ao menu</a>
</div>
</div>

<!-- VALOR DA DIÁRIA + KM FINAL -->
<script>
const tipos = {
    "1": 132.02,
    "2": 165.45,
    "3": 206.28,
    "4": 268.95,
    "5": 398.48
};

const tipoEl = document.getElementById('tipo');
const diariaEl = document.getElementById('valor_diaria');
const kmAtualEl = document.getElementById('km_atual');
const kmFinalEl = document.getElementById('km_final');

tipoEl.addEventListener('change', function () {
    if (this.value) {
        diariaEl.value = "R$ " + tipos[this.value].toLocaleString('pt-BR', {
            minimumFractionDigits: 2
        });
    } else {
        diariaEl.value = '';
    }
});

kmAtualEl.addEventListener('input', function () {
    kmFinalEl.value = this.value;
});
</script>

</body>
</html>
