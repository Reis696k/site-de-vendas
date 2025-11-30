<?php
require_once "config.php";

$nome = $email = $senha = $confirmar_senha = "";
$nome_err = $email_err = $senha_err = $confirmar_senha_err = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validação do nome
    if (empty(trim($_POST["nome"]))) {
        $nome_err = "Por favor, insira um nome.";
    } else {
        $nome = trim($_POST["nome"]);
    }

    // Validação do email
    if (empty(trim($_POST["email"]))) {
        $email_err = "Por favor, insira um e-mail.";
    } elseif (!filter_var(trim($_POST["email"]), FILTER_VALIDATE_EMAIL)) {
        $email_err = "Por favor, insira um e-mail válido.";
    } else {
        $email = trim($_POST["email"]);
        
        // Verifica se o email já existe usando Prepared Statement
        $sql = "SELECT id FROM usuarios WHERE email = ?";
        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "s", $param_email);
            $param_email = $email;
            
            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_store_result($stmt);
                if (mysqli_stmt_num_rows($stmt) == 1) {
                    $email_err = "Este e-mail já está cadastrado.";
                }
            } else {
                echo "Ops! Algo deu errado. Por favor, tente novamente mais tarde.";
            }
            mysqli_stmt_close($stmt);
        }
    }

    // Validação da senha
    if (empty(trim($_POST["senha"]))) {
        $senha_err = "Por favor, insira uma senha.";
    } elseif (strlen(trim($_POST["senha"])) < MIN_LENGTH_SENHA) {
        $senha_err = "A senha deve ter pelo menos " . MIN_LENGTH_SENHA . " caracteres.";
    } else {
        $senha = trim($_POST["senha"]);
    }

    // Validação da confirmação de senha
    if (empty(trim($_POST["confirmar_senha"]))) {
        $confirmar_senha_err = "Por favor, confirme a senha.";
    } else {
        $confirmar_senha = trim($_POST["confirmar_senha"]);
        if (empty($senha_err) && ($senha != $confirmar_senha)) {
            $confirmar_senha_err = "As senhas não coincidem.";
        }
    }

    // Validação da pergunta de segurança
    $pergunta_seguranca = "";
    $resposta_seguranca = "";
    if (!empty(trim($_POST["pergunta_seguranca"]))) {
        $pergunta_seguranca = trim($_POST["pergunta_seguranca"]);
    }
    if (!empty(trim($_POST["resposta_seguranca"]))) {
        $resposta_seguranca = trim($_POST["resposta_seguranca"]);
    }

    // Insere no banco se não houver erros
    if (empty($nome_err) && empty($email_err) && empty($senha_err) && empty($confirmar_senha_err)) {
        $sql = "INSERT INTO usuarios (nome, email, senha, pergunta_seguranca, resposta_seguranca) VALUES (?, ?, ?, ?, ?)";
        
        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "sssss", $param_nome, $param_email, $param_senha, $param_pergunta, $param_resposta);
            
            $param_nome = $nome;
            $param_email = $email;
            $param_senha = password_hash($senha, PASSWORD_DEFAULT);
            $param_pergunta = $pergunta_seguranca;
            $param_resposta = !empty($resposta_seguranca) ? password_hash(strtolower(trim($resposta_seguranca)), PASSWORD_DEFAULT) : null;
            
            if (mysqli_stmt_execute($stmt)) {
                header("location: login.php?registro=sucesso");
                exit();
            } else {
                echo "Ops! Algo deu errado. Por favor, tente novamente mais tarde.";
            }
            mysqli_stmt_close($stmt);
        }
    }
    mysqli_close($link);
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - Sistema de Autenticação</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="form_style.css">
</head>
<body>
    <div class="container">
        <div class="form-wrapper">
            <h2>Cadastro de Usuário</h2>
            <p>Por favor, preencha este formulário para criar uma conta.</p>
            
            <?php if (isset($_GET['registro']) && $_GET['registro'] == 'sucesso'): ?>
                <div class="alert alert-success">Cadastro realizado com sucesso! Você pode fazer login agora.</div>
            <?php endif; ?>
            
            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" id="formCadastro" novalidate>
                <div class="form-group <?php echo (!empty($nome_err)) ? 'has-error' : ''; ?>">
                    <label>Nome</label>
                    <input type="text" name="nome" class="form-control" value="<?php echo $nome; ?>" required>
                    <span class="help-block"><?php echo $nome_err; ?></span>
                </div>
                
                <div class="form-group <?php echo (!empty($email_err)) ? 'has-error' : ''; ?>">
                    <label>E-mail</label>
                    <input type="email" name="email" class="form-control" value="<?php echo $email; ?>" required>
                    <span class="help-block"><?php echo $email_err; ?></span>
                </div>
                
                <div class="form-group <?php echo (!empty($senha_err)) ? 'has-error' : ''; ?>">
                    <label>Senha</label>
                    <input type="password" name="senha" class="form-control" id="senha" required minlength="<?php echo MIN_LENGTH_SENHA; ?>">
                    <span class="help-block"><?php echo $senha_err; ?></span>
                    <small class="form-text">Mínimo de <?php echo MIN_LENGTH_SENHA; ?> caracteres</small>
                </div>
                
                <div class="form-group <?php echo (!empty($confirmar_senha_err)) ? 'has-error' : ''; ?>">
                    <label>Confirmar Senha</label>
                    <input type="password" name="confirmar_senha" class="form-control" id="confirmar_senha" required>
                    <span class="help-block"><?php echo $confirmar_senha_err; ?></span>
                </div>

                <div class="form-group">
                    <label>Pergunta de Segurança (Opcional - para recuperação de senha)</label>
                    <input type="text" name="pergunta_seguranca" class="form-control" placeholder="Ex: Qual o nome do seu primeiro animal de estimação?">
                </div>

                <div class="form-group">
                    <label>Resposta da Pergunta de Segurança</label>
                    <input type="text" name="resposta_seguranca" class="form-control" placeholder="Sua resposta">
                </div>
                
                <div class="form-group">
                    <input type="submit" class="btn btn-primary" value="Cadastrar">
                    <input type="reset" class="btn btn-default" value="Limpar">
                </div>
                
                <p>Já tem uma conta? <a href="login.php">Faça login aqui</a>.</p>
            </form>
        </div>
    </div>

    <script>
        // Validação frontend
        document.getElementById('formCadastro').addEventListener('submit', function(e) {
            const email = document.querySelector('input[name="email"]').value;
            const senha = document.querySelector('input[name="senha"]').value;
            const confirmarSenha = document.querySelector('input[name="confirmar_senha"]').value;
            
            // Validação de email
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                e.preventDefault();
                alert('Por favor, insira um e-mail válido.');
                return false;
            }
            
            // Validação de senha
            if (senha.length < <?php echo MIN_LENGTH_SENHA; ?>) {
                e.preventDefault();
                alert('A senha deve ter pelo menos <?php echo MIN_LENGTH_SENHA; ?> caracteres.');
                return false;
            }
            
            // Validação de confirmação de senha
            if (senha !== confirmarSenha) {
                e.preventDefault();
                alert('As senhas não coincidem.');
                return false;
            }
        });

        // Validação em tempo real da confirmação de senha
        document.getElementById('confirmar_senha').addEventListener('input', function() {
            const senha = document.getElementById('senha').value;
            const confirmarSenha = this.value;
            
            if (confirmarSenha && senha !== confirmarSenha) {
                this.setCustomValidity('As senhas não coincidem.');
            } else {
                this.setCustomValidity('');
            }
        });
    </script>
</body>
</html>

