<?php
include 'conexao.php';

/*
  ESTE ARQUIVO:
  - cria APENAS UM admin
  - gera senha criptografada
  - evita duplicação
*/

$usuario = "professor";
$senha_pura = "123456";
$senha_hash = password_hash($senha_pura, PASSWORD_DEFAULT);
$perfil = "ADMIN";

/* Garantia extra: remove qualquer admin duplicado */
$conn->query("DELETE FROM usuario WHERE usuario = '$usuario'");

/* Cria o admin único */
$sql = "INSERT INTO usuario (usuario, senha, perfil)
        VALUES ('$usuario', '$senha_hash', '$perfil')";

if ($conn->query($sql)) {
    echo "✅ Usuário ADMIN criado com sucesso!<br>";
    echo "Usuário: <b>admin</b><br>";
    echo "Senha: <b>123456</b>";
} else {
    echo "❌ Erro ao criar usuário admin";
}
