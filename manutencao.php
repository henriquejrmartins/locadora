<?php
include 'conexao.php';

session_start();
if (!in_array($_SESSION['perfil'], ['ADMIN','GERENTE','MECANICO'])) {
    header("Location: index.php");
    exit;
}


/* Veículos em manutenção */
$manutencoes = $conn->query("
    SELECT m.id, v.modelo, v.placa
    FROM manutencao m
    JOIN veiculo v ON v.id = m.id_veiculo
    WHERE m.status = 'EM_MANUTENCAO'
");

/* Funcionários mecânicos */
$mecanicos = $conn->query("
    SELECT id, nome FROM funcionario
    WHERE cargo = 'MECANICO'
");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Manutenção de Veículo</title>

<style>
body {
    margin:0;
    font-family:Arial;
    background:#f2f4f8;
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
}
.container {
    background:#fff;
    padding:30px;
    width:100%;
    max-width:650px;
    border-radius:8px;
    box-shadow:0 0 15px rgba(0,0,0,0.1);
}
.grupo { margin-bottom:15px; }
label { font-weight:bold; }
input, textarea, select {
    width:100%;
    padding:10px;
    border:1px solid #ccc;
    border-radius:5px;
}
.btn {
    width:100%;
    padding:12px;
    background:#2c7be5;
    color:#fff;
    border:none;
    font-size:16px;
}
</style>
</head>

<body>
<div class="container">
<h2>Manutenção de Veículo</h2>

<form method="POST">

<div class="grupo">
<label>Veículo em Manutenção</label>
<select name="id_manutencao" required>
<option value="">Selecione</option>
<?php while ($m = $manutencoes->fetch_assoc()) { ?>
<option value="<?= $m['id'] ?>">
<?= $m['modelo'] ?> (<?= $m['placa'] ?>)
</option>
<?php } ?>
</select>
</div>

<div class="grupo">
<label>Mecânico Responsável</label>
<select name="id_funcionario" required>
<option value="">Selecione</option>
<?php while ($f = $mecanicos->fetch_assoc()) { ?>
<option value="<?= $f['id'] ?>"><?= $f['nome'] ?></option>
<?php } ?>
</select>
</div>

<div class="grupo">
<label>Data de Saída</label>
<input type="date" name="data_saida" required>
</div>

<div class="grupo">
<label>Descrição do Serviço</label>
<textarea name="descricao" required></textarea>
</div>

<div class="grupo">
<label>Custo (R$)</label>
<input type="number" step="0.01" name="custo" required>
</div>

<button class="btn" type="submit">Finalizar Manutenção</button>
</form>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id_manutencao  = $_POST['id_manutencao'];
    $id_funcionario = $_POST['id_funcionario'];
    $data_saida     = $_POST['data_saida'];
    $descricao      = mb_strtoupper($_POST['descricao'], 'UTF-8');
    $custo          = $_POST['custo'];

    /* Atualiza manutenção */
    $conn->query("
        UPDATE manutencao
        SET data_saida = '$data_saida',
            descricao = '$descricao',
            custo = '$custo',
            status = 'FINALIZADA',
            id_funcionario = '$id_funcionario'
        WHERE id = '$id_manutencao'
    ");

    /* Libera veículo */
    $conn->query("
        UPDATE veiculo
        SET status = 'DISPONIVEL'
        WHERE id = (
            SELECT id_veiculo FROM manutencao WHERE id = '$id_manutencao'
        )
    ");

    echo "<p style='color:green;text-align:center'>
        Manutenção finalizada. Veículo liberado para locação.
    </p>";
}
?>

</div>
</body>
</html>
