<?php
require_once "config.php";

$email = $senha = "";
$email_err = $senha_err = "";
$bloqueado = false;
$mensagem_bloqueio = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validação do email
    if (empty(trim($_POST["email"]))) {
        $email_err = "Por favor, insira o e-mail.";
    } else {
        $email = trim($_POST["email"]);
    }

    // Validação da senha
    if (empty(trim($_POST["senha"]))) {
        $senha_err = "Por favor, insira a senha.";
    } else {
        $senha = trim($_POST["senha"]);
    }

    // Validação de credenciais
    if (empty($email_err) && empty($senha_err)) {
        $sql = "SELECT id, nome, email, senha, tentativas_login, ultima_tentativa, bloqueado_ate FROM usuarios WHERE email = ?";
        
        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "s", $param_email);
            $param_email = $email;
            
            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_store_result($stmt);
                
                if (mysqli_stmt_num_rows($stmt) == 1) {
                    mysqli_stmt_bind_result($stmt, $id, $nome, $db_email, $hashed_password, $tentativas, $ultima_tentativa, $bloqueado_ate);
                    mysqli_stmt_fetch($stmt);
                    
                    // Verifica se a conta está bloqueada
                    if ($bloqueado_ate && strtotime($bloqueado_ate) > time()) {
                        $bloqueado = true;
                        $tempo_restante = ceil((strtotime($bloqueado_ate) - time()) / 60);
                        $mensagem_bloqueio = "Conta bloqueada. Tente novamente em " . $tempo_restante . " minuto(s).";
                    } else {
                        // Verifica a senha
                        if (password_verify($senha, $hashed_password)) {
                            // Login bem-sucedido - reseta tentativas
                            $sql_update = "UPDATE usuarios SET tentativas_login = 0, ultima_tentativa = NULL, bloqueado_ate = NULL WHERE id = ?";
                            if ($stmt_update = mysqli_prepare($link, $sql_update)) {
                                mysqli_stmt_bind_param($stmt_update, "i", $id);
                                mysqli_stmt_execute($stmt_update);
                                mysqli_stmt_close($stmt_update);
                            }
                            
                            // Inicia a sessão
                            session_start();
                            $_SESSION["loggedin"] = true;
                            $_SESSION["id"] = $id;
                            $_SESSION["nome"] = $nome;
                            $_SESSION["email"] = $db_email;
                            
                            header("location: welcome.php");
                            exit();
                        } else {
                            // Senha incorreta - incrementa tentativas
                            $tentativas++;
                            $ultima_tentativa = date('Y-m-d H:i:s');
                            $bloqueado_ate = null;
                            
                            if ($tentativas >= MAX_TENTATIVAS_LOGIN) {
                                $bloqueado_ate = date('Y-m-d H:i:s', strtotime('+' . TEMPO_BLOQUEIO_MINUTOS . ' minutes'));
                                $mensagem_bloqueio = "Muitas tentativas falharam. Conta bloqueada por " . TEMPO_BLOQUEIO_MINUTOS . " minutos.";
                            } else {
                                $tentativas_restantes = MAX_TENTATIVAS_LOGIN - $tentativas;
                                $senha_err = "Senha incorreta. Tentativas restantes: " . $tentativas_restantes;
                            }
                            
                            // Atualiza tentativas no banco
                            $sql_update = "UPDATE usuarios SET tentativas_login = ?, ultima_tentativa = ?, bloqueado_ate = ? WHERE id = ?";
                            if ($stmt_update = mysqli_prepare($link, $sql_update)) {
                                mysqli_stmt_bind_param($stmt_update, "issi", $tentativas, $ultima_tentativa, $bloqueado_ate, $id);
                                mysqli_stmt_execute($stmt_update);
                                mysqli_stmt_close($stmt_update);
                            }
                        }
                    }
                } else {
                    $email_err = "Nenhuma conta encontrada com este e-mail.";
                }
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
    <title>Login - Sistema de Autenticação</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="form_style.css">
</head>
<body>
    <div class="container">
        <div class="form-wrapper">
            <h2>Login</h2>
            <p>Por favor, preencha suas credenciais para fazer login.</p>
            
            <?php if (isset($_GET['registro']) && $_GET['registro'] == 'sucesso'): ?>
                <div class="alert alert-success">Cadastro realizado com sucesso! Você pode fazer login agora.</div>
            <?php endif; ?>
            
            <?php if (isset($_GET['logout']) && $_GET['logout'] == 'sucesso'): ?>
                <div class="alert alert-info">Você foi desconectado com sucesso.</div>
            <?php endif; ?>
            
            <?php if ($bloqueado): ?>
                <div class="alert alert-danger"><?php echo $mensagem_bloqueio; ?></div>
            <?php endif; ?>
            
            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" id="formLogin" novalidate>
                <div class="form-group <?php echo (!empty($email_err)) ? 'has-error' : ''; ?>">
                    <label>E-mail</label>
                    <input type="email" name="email" class="form-control" value="<?php echo $email; ?>" required>
                    <span class="help-block"><?php echo $email_err; ?></span>
                </div>
                
                <div class="form-group <?php echo (!empty($senha_err)) ? 'has-error' : ''; ?>">
                    <label>Senha</label>
                    <input type="password" name="senha" class="form-control" required>
                    <span class="help-block"><?php echo $senha_err; ?></span>
                </div>
                
                <div class="form-group">
                    <input type="submit" class="btn btn-primary" value="Login">
                </div>
                
                <p>Não tem uma conta? <a href="cadastro.php">Cadastre-se aqui</a>.</p>
                <p><a href="recuperacao.php">Esqueci minha senha</a></p>
            </form>
        </div>
    </div>

    <script>
        // Validação frontend
        document.getElementById('formLogin').addEventListener('submit', function(e) {
            const email = document.querySelector('input[name="email"]').value;
            const senha = document.querySelector('input[name="senha"]').value;
            
            // Validação de email
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                e.preventDefault();
                alert('Por favor, insira um e-mail válido.');
                return false;
            }
            
            // Validação de senha
            if (senha.length === 0) {
                e.preventDefault();
                alert('Por favor, insira sua senha.');
                return false;
            }
        });
    </script>
</body>
</html>

