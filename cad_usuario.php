<?php
// Incluir arquivo de conexão
include 'conexao.php';

// Verificar se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Receber dados do formulário
    $nome = $conexao->real_escape_string($_POST['nome']);
    $email = $conexao->real_escape_string($_POST['email']);
    $data_nascimento = $conexao->real_escape_string($_POST['dataNascimento']);
    $telefone = $conexao->real_escape_string($_POST['telefone']);
    $cpf = $conexao->real_escape_string($_POST['cpf']);
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

    // SQL para inserir no banco
    $sql = "INSERT INTO tb_cadastro (nome, email, data_nasci, telefone, cpf, senha) 
            VALUES ('$nome', '$email', '$data_nascimento', '$telefone', '$cpf', '$senha')";

    // Executar a query
    if ($conexao->query($sql) === TRUE) {
        echo "<script>
                alert('Cadastro realizado com sucesso!');
                window.location.href = 'login.html';
              </script>";
    } else {
        echo "<script>alert('Erro no cadastro: " . $conexao->error . "');</script>";
    }
    
    // Fechar conexão
    $conexao->close();
}
?>
