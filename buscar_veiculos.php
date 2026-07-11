<?php
include 'conexao.php';

$tipo = $_GET['tipo'];

$result = $conn->query("
    SELECT id, modelo, placa
    FROM veiculo
    WHERE tipo='$tipo' AND status='DISPONIVEL'
");

echo "<option value=''>Selecione</option>";
while ($v = $result->fetch_assoc()) {
    echo "<option value='{$v['id']}'>
        {$v['id']} - {$v['modelo']} ({$v['placa']})
    </option>";
}
