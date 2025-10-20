<?php
// Configurações do banco de dados
$servidor = "localhost";    // Servidor
$usuario = "root";          // Seu usuário MySQL
$senha = "";                // Sua senha MySQL (vazia se for XAMPP)
$banco = "cuidemais"; // Nome do banco onde está tb_cadastro

// Criar conexão
$conexao = new mysqli($servidor, $usuario, $senha, $banco);

// Verificar conexão
if ($conexao->connect_error) {
    echo("Erro na conexão: " . $conexao->connect_error);
}

// Definir charset para utf8
$conexao->set_charset("utf8");
?>