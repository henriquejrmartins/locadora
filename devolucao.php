<?php
include 'conexao.php';

/* Veículos locados */
$locacoes = $conn->query("
    SELECT l.id AS id_locacao, v.id AS id_veiculo, v.modelo, v.placa
    FROM locacao l
    JOIN veiculo v ON v.id = l.id_veiculo
    WHERE v.status = 'LOCADO'
");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Devolução de Veículo</title>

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
    max-width:600px;
    border-radius:8px;
    box-shadow:0 0 15px rgba(0,0,0,0.1);
}
.grupo { margin-bottom:15px; }
label { font-weight:bold; }
input, select {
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
<h2>Devolução de Veículo</h2>

<form method="POST">

<div class="grupo">
<label>Veículo Locado</label>
<select name="id_locacao" required>
<option value="">Selecione</option>
<?php while ($l = $locacoes->fetch_assoc()) { ?>
<option value="<?= $l['id_locacao'] ?>">
<?= $l['id_veiculo'] ?> - <?= $l['modelo'] ?> (<?= $l['placa'] ?>)
</option>
<?php } ?>
</select>
</div>

<div class="grupo">
<label>KM Final</label>
<input type="number" name="km_final" required>
</div>

<button class="btn" type="submit">Confirmar Devolução</button>
</form>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id_locacao = $_POST['id_locacao'];
    $km_final   = $_POST['km_final'];

    /* Atualiza KM e status do veículo */
    $conn->query("
        UPDATE veiculo v
        JOIN locacao l ON l.id_veiculo = v.id
        SET v.km_final = '$km_final',
            v.status = 'MANUTENCAO'
        WHERE l.id = '$id_locacao'
    ");

    /* Cria registro de manutenção (entrada) */
    $conn->query("
        INSERT INTO manutencao
        (id_veiculo, data_manutencao, status)
        SELECT id_veiculo, CURDATE(), 'EM_MANUTENCAO'
        FROM locacao WHERE id = '$id_locacao'
    ");

    echo "<p style='color:green;text-align:center'>
        Devolução concluída. Veículo enviado para manutenção.
    </p>";
}
?>

</div>
</body>
</html>
