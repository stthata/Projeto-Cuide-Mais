

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - Cuide+</title>
    <link rel="stylesheet" href="cadastro.css">
</head>
<body>
<link rel="stylesheet" href="https://cdn.positus.global/production/resources/robbu/whatsapp-button/whatsapp-button.css">
<a id="robbu-whatsapp-button" target="_blank" href="https://api.whatsapp.com/send?phone=5531983441152&text=Ol%C3%A1,%20gostaria%20de%20conhecer%20mais%20sobre%20o%20projeto%20Cuide+!">
  <div class="rwb-tooltip">Fale conosco pelo nosso WhatsApp!</div>
  <img src="https://cdn.positus.global/production/resources/robbu/whatsapp-button/whatsapp-icon.svg">
</a>
    <header>
        <img src="cuideMais.jpeg" class="cuideMais" alt="Logo Cuide+">
    </header>
    <main>
        <div class="cadastro-container">
            <h1>Cadastro</h1>
            <form id="cadastroForm" action="cad_usuario.php" method="post">
                <!-- Nome -->
                <div class="form-group">
                    <label for="nome">Nome Completo:</label>
                    <input type="text" id="nome" name="nome" required placeholder="Digite seu nome completo">
                    <small class="ajuda-texto">Mínimo 3 caracteres</small>
                </div>
                
                <!-- Email -->
                <div class="form-group">
                    <label for="email">E-mail:</label>
                    <input type="email" id="email" name="email" required placeholder="seu@email.com">
                </div>
                
                <!-- Data de Nascimento -->
                <div class="form-group">
                    <label for="dataNascimento">Data de Nascimento:</label>
                    <input type="date" id="dataNascimento" name="dataNascimento" required>
                </div>
                
                <!-- Telefone -->
                <div class="form-group">
                    <label for="telefone">Telefone:</label>
                    <input type="tel" id="telefone" name="telefone" required placeholder="(11) 99999-9999">
                    <small class="ajuda-texto">Formato: (DD) 99999-9999</small>
                </div>
                
                <!-- CPF -->
                <div class="form-group">
                    <label for="cpf">CPF:</label>
                    <input type="text" id="cpf" name="cpf" required placeholder="000.000.000-00">
                    <small class="ajuda-texto">Apenas números</small>
                </div>
                
                <!-- Senha -->
                <div class="form-group">
                    <label for="senha">Senha:</label>
                    <input type="password" id="senha" name="senha" required>
                    <small class="ajuda-texto">Mínimo 6 caracteres</small>
                </div>
                
                <!-- Confirmar Senha -->
                <div class="form-group">
                    <label for="confirmar-senha">Confirmar Senha:</label>
                    <input type="password" id="confirmar-senha" name="confirmar-senha" required>
                </div>
                
                <button type="submit" class="botao">Cadastrar</button>
            </form>
            <p>Já tem conta? <a href="index.html">Faça login</a></p>
        </div>
    </main>

    <footer id="rodape">
        <div class="container-rodape">
            <p>&copy; 2025 Cuide+. Todos os direitos reservados.</p>
        </div>
    </footer>

    <script>
        document.getElementById('cadastroForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Obter valores dos campos
            const nome = document.getElementById('nome').value;
            const email = document.getElementById('email').value;
            const dataNascimento = document.getElementById('dataNascimento').value;
            const telefone = document.getElementById('telefone').value;
            const cpf = document.getElementById('cpf').value;
            const senha = document.getElementById('senha').value;
            const confirmarSenha = document.getElementById('confirmar-senha').value;
            
            // Validações básicas
            if (!nome || !email || !dataNascimento || !telefone || !cpf || !senha || !confirmarSenha) {
                alert('Por favor, preencha todos os campos!');
                return;
            }
            
            // Validação do nome
            if (nome.length < 3) {
                alert('O nome deve ter pelo menos 3 caracteres!');
                return;
            }
            
            // Validação da senha
            if (senha.length < 6) {
                alert('A senha deve ter pelo menos 6 caracteres!');
                return;
            }
            
            // Validação de confirmação de senha
            if (senha !== confirmarSenha) {
                alert('As senhas não coincidem!');
                return;
            }
            
            // Validação da data de nascimento
            const dataNasc = new Date(dataNascimento);
            const hoje = new Date();
            if (dataNasc >= hoje) {
                alert('Data de nascimento inválida!');
                return;
            }
            
            // Validação do CPF (formato básico)
            const cpfLimpo = cpf.replace(/\D/g, '');
            if (cpfLimpo.length !== 11) {
                alert('CPF inválido! Deve conter 11 dígitos.');
                return;
            }
            
            // Se todas as validações passarem, redireciona
            alert('Cadastro realizado com sucesso!');
            window.location.href = 'inicio.html';
        });

        // Máscara para telefone
        document.getElementById('telefone').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length <= 11) {
                if (value.length <= 2) {
                    value = value.replace(/^(\d{0,2})/, '($1');
                } else if (value.length <= 6) {
                    value = value.replace(/^(\d{2})(\d{0,4})/, '($1) $2');
                } else if (value.length <= 10) {
                    value = value.replace(/^(\d{2})(\d{4})(\d{0,4})/, '($1) $2-$3');
                } else {
                    value = value.replace(/^(\d{2})(\d{5})(\d{0,4})/, '($1) $2-$3');
                }
                e.target.value = value;
            }
        });

        // Máscara para CPF
        document.getElementById('cpf').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length <= 11) {
                if (value.length <= 3) {
                    value = value.replace(/^(\d{0,3})/, '$1');
                } else if (value.length <= 6) {
                    value = value.replace(/^(\d{3})(\d{0,3})/, '$1.$2');
                } else if (value.length <= 9) {
                    value = value.replace(/^(\d{3})(\d{3})(\d{0,3})/, '$1.$2.$3');
                } else {
                    value = value.replace(/^(\d{3})(\d{3})(\d{3})(\d{0,2})/, '$1.$2.$3-$4');
                }
                e.target.value = value;
            }
        });
    </script>
</body>
</html>