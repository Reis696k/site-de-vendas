<?php
require_once "config.php";

// Verifica se o usuário está logado
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login.php");
    exit();
}

$nome = $_SESSION["nome"];
$email = $_SESSION["email"];
$senha_atual = "";
$nova_senha = "";
$confirmar_senha = "";
$nome_err = $email_err = $senha_atual_err = $nova_senha_err = $confirmar_senha_err = "";
$mensagem_sucesso = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Atualização de nome
    if (isset($_POST["atualizar_nome"])) {
        if (empty(trim($_POST["nome"]))) {
            $nome_err = "Por favor, insira um nome.";
        } else {
            $nome = trim($_POST["nome"]);
            
            $sql = "UPDATE usuarios SET nome = ? WHERE id = ?";
            if ($stmt = mysqli_prepare($link, $sql)) {
                mysqli_stmt_bind_param($stmt, "si", $param_nome, $param_id);
                $param_nome = $nome;
                $param_id = $_SESSION["id"];
                
                if (mysqli_stmt_execute($stmt)) {
                    $_SESSION["nome"] = $nome;
                    $mensagem_sucesso = "Nome atualizado com sucesso!";
                } else {
                    echo "Ops! Algo deu errado. Por favor, tente novamente mais tarde.";
                }
                mysqli_stmt_close($stmt);
            }
        }
    }
    
    // Atualização de email
    if (isset($_POST["atualizar_email"])) {
        if (empty(trim($_POST["email"]))) {
            $email_err = "Por favor, insira um e-mail.";
        } elseif (!filter_var(trim($_POST["email"]), FILTER_VALIDATE_EMAIL)) {
            $email_err = "Por favor, insira um e-mail válido.";
        } else {
            $novo_email = trim($_POST["email"]);
            
            // Verifica se o email já existe em outra conta
            $sql = "SELECT id FROM usuarios WHERE email = ? AND id != ?";
            if ($stmt = mysqli_prepare($link, $sql)) {
                mysqli_stmt_bind_param($stmt, "si", $param_email, $param_id);
                $param_email = $novo_email;
                $param_id = $_SESSION["id"];
                
                if (mysqli_stmt_execute($stmt)) {
                    mysqli_stmt_store_result($stmt);
                    if (mysqli_stmt_num_rows($stmt) == 1) {
                        $email_err = "Este e-mail já está cadastrado.";
                    } else {
                        $sql_update = "UPDATE usuarios SET email = ? WHERE id = ?";
                        if ($stmt_update = mysqli_prepare($link, $sql_update)) {
                            mysqli_stmt_bind_param($stmt_update, "si", $param_email, $param_id);
                            if (mysqli_stmt_execute($stmt_update)) {
                                $_SESSION["email"] = $novo_email;
                                $email = $novo_email;
                                $mensagem_sucesso = "E-mail atualizado com sucesso!";
                            }
                            mysqli_stmt_close($stmt_update);
                        }
                    }
                }
                mysqli_stmt_close($stmt);
            }
        }
    }
    
    // Atualização de senha
    if (isset($_POST["atualizar_senha"])) {
        if (empty(trim($_POST["senha_atual"]))) {
            $senha_atual_err = "Por favor, insira sua senha atual.";
        } else {
            $senha_atual = trim($_POST["senha_atual"]);
            
            // Verifica a senha atual
            $sql = "SELECT senha FROM usuarios WHERE id = ?";
            if ($stmt = mysqli_prepare($link, $sql)) {
                mysqli_stmt_bind_param($stmt, "i", $param_id);
                $param_id = $_SESSION["id"];
                
                if (mysqli_stmt_execute($stmt)) {
                    mysqli_stmt_bind_result($stmt, $hashed_password);
                    mysqli_stmt_fetch($stmt);
                    
                    if (!password_verify($senha_atual, $hashed_password)) {
                        $senha_atual_err = "Senha atual incorreta.";
                    } else {
                        // Valida nova senha
                        if (empty(trim($_POST["nova_senha"]))) {
                            $nova_senha_err = "Por favor, insira uma nova senha.";
                        } elseif (strlen(trim($_POST["nova_senha"])) < MIN_LENGTH_SENHA) {
                            $nova_senha_err = "A senha deve ter pelo menos " . MIN_LENGTH_SENHA . " caracteres.";
                        } else {
                            $nova_senha = trim($_POST["nova_senha"]);
                        }
                        
                        if (empty(trim($_POST["confirmar_senha"]))) {
                            $confirmar_senha_err = "Por favor, confirme a nova senha.";
                        } else {
                            $confirmar_senha = trim($_POST["confirmar_senha"]);
                            if (!empty($nova_senha) && $nova_senha != $confirmar_senha) {
                                $confirmar_senha_err = "As senhas não coincidem.";
                            }
                        }
                        
                        // Atualiza a senha se não houver erros
                        if (empty($senha_atual_err) && empty($nova_senha_err) && empty($confirmar_senha_err)) {
                            $sql_update = "UPDATE usuarios SET senha = ? WHERE id = ?";
                            if ($stmt_update = mysqli_prepare($link, $sql_update)) {
                                mysqli_stmt_bind_param($stmt_update, "si", $param_senha, $param_id);
                                $param_senha = password_hash($nova_senha, PASSWORD_DEFAULT);
                                
                                if (mysqli_stmt_execute($stmt_update)) {
                                    $mensagem_sucesso = "Senha atualizada com sucesso!";
                                    $senha_atual = $nova_senha = $confirmar_senha = "";
                                }
                                mysqli_stmt_close($stmt_update);
                            }
                        }
                    }
                }
                mysqli_stmt_close($stmt);
            }
        }
    }
}
mysqli_close($link);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Perfil - Sistema de Autenticação</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="form_style.css">
</head>
<body>
    <div class="container">
        <div class="form-wrapper">
            <h2>Editar Perfil</h2>
            
            <?php if (!empty($mensagem_sucesso)): ?>
                <div class="alert alert-success"><?php echo $mensagem_sucesso; ?></div>
            <?php endif; ?>
            
            <div class="profile-sections">
                <!-- Seção: Atualizar Nome -->
                <div class="profile-section">
                    <h3>Alterar Nome</h3>
                    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                        <input type="hidden" name="atualizar_nome" value="1">
                        <div class="form-group <?php echo (!empty($nome_err)) ? 'has-error' : ''; ?>">
                            <label>Nome</label>
                            <input type="text" name="nome" class="form-control" value="<?php echo htmlspecialchars($nome); ?>" required>
                            <span class="help-block"><?php echo $nome_err; ?></span>
                        </div>
                        <div class="form-group">
                            <input type="submit" class="btn btn-primary" value="Atualizar Nome">
                        </div>
                    </form>
                </div>
                
                <!-- Seção: Atualizar E-mail -->
                <div class="profile-section">
                    <h3>Alterar E-mail</h3>
                    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" id="formEmail">
                        <input type="hidden" name="atualizar_email" value="1">
                        <div class="form-group <?php echo (!empty($email_err)) ? 'has-error' : ''; ?>">
                            <label>E-mail</label>
                            <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($email); ?>" required>
                            <span class="help-block"><?php echo $email_err; ?></span>
                        </div>
                        <div class="form-group">
                            <input type="submit" class="btn btn-primary" value="Atualizar E-mail">
                        </div>
                    </form>
                </div>
                
                <!-- Seção: Atualizar Senha -->
                <div class="profile-section">
                    <h3>Alterar Senha</h3>
                    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" id="formSenha">
                        <input type="hidden" name="atualizar_senha" value="1">
                        <div class="form-group <?php echo (!empty($senha_atual_err)) ? 'has-error' : ''; ?>">
                            <label>Senha Atual</label>
                            <input type="password" name="senha_atual" class="form-control" required>
                            <span class="help-block"><?php echo $senha_atual_err; ?></span>
                        </div>
                        <div class="form-group <?php echo (!empty($nova_senha_err)) ? 'has-error' : ''; ?>">
                            <label>Nova Senha</label>
                            <input type="password" name="nova_senha" class="form-control" id="nova_senha_perfil" required minlength="<?php echo MIN_LENGTH_SENHA; ?>">
                            <span class="help-block"><?php echo $nova_senha_err; ?></span>
                            <small class="form-text">Mínimo de <?php echo MIN_LENGTH_SENHA; ?> caracteres</small>
                        </div>
                        <div class="form-group <?php echo (!empty($confirmar_senha_err)) ? 'has-error' : ''; ?>">
                            <label>Confirmar Nova Senha</label>
                            <input type="password" name="confirmar_senha" class="form-control" id="confirmar_senha_perfil" required>
                            <span class="help-block"><?php echo $confirmar_senha_err; ?></span>
                        </div>
                        <div class="form-group">
                            <input type="submit" class="btn btn-primary" value="Atualizar Senha">
                        </div>
                    </form>
                </div>
            </div>
            
            <div class="form-group">
                <a href="welcome.php" class="btn btn-default">Voltar ao Dashboard</a>
            </div>
        </div>
    </div>

    <script>
        // Validação frontend para email
        document.getElementById('formEmail').addEventListener('submit', function(e) {
            const email = document.querySelector('input[name="email"]').value;
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                e.preventDefault();
                alert('Por favor, insira um e-mail válido.');
                return false;
            }
        });

        // Validação frontend para senha
        document.getElementById('formSenha').addEventListener('submit', function(e) {
            const novaSenha = document.getElementById('nova_senha_perfil').value;
            const confirmarSenha = document.getElementById('confirmar_senha_perfil').value;
            
            if (novaSenha.length < <?php echo MIN_LENGTH_SENHA; ?>) {
                e.preventDefault();
                alert('A senha deve ter pelo menos <?php echo MIN_LENGTH_SENHA; ?> caracteres.');
                return false;
            }
            
            if (novaSenha !== confirmarSenha) {
                e.preventDefault();
                alert('As senhas não coincidem.');
                return false;
            }
        });

        document.getElementById('confirmar_senha_perfil').addEventListener('input', function() {
            const novaSenha = document.getElementById('nova_senha_perfil').value;
            const confirmarSenha = this.value;
            
            if (confirmarSenha && novaSenha !== confirmarSenha) {
                this.setCustomValidity('As senhas não coincidem.');
            } else {
                this.setCustomValidity('');
            }
        });
    </script>
</body>
</html>

