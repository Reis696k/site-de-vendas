<?php
require_once "config.php";

$email = "";
$email_err = "";
$pergunta_seguranca = "";
$resposta = "";
$resposta_err = "";
$nova_senha = "";
$nova_senha_err = "";
$confirmar_senha = "";
$confirmar_senha_err = "";
$etapa = "email"; // email, pergunta, nova_senha
$usuario_id = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["etapa"])) {
        $etapa = $_POST["etapa"];
    }
    
    // Etapa 1: Verificar email
    if ($etapa == "email") {
        if (empty(trim($_POST["email"]))) {
            $email_err = "Por favor, insira o e-mail.";
        } else {
            $email = trim($_POST["email"]);
            
            // Busca o usuário e a pergunta de segurança
            $sql = "SELECT id, pergunta_seguranca FROM usuarios WHERE email = ?";
            if ($stmt = mysqli_prepare($link, $sql)) {
                mysqli_stmt_bind_param($stmt, "s", $param_email);
                $param_email = $email;
                
                if (mysqli_stmt_execute($stmt)) {
                    mysqli_stmt_bind_result($stmt, $id, $pergunta);
                    if (mysqli_stmt_fetch($stmt)) {
                        if (!empty($pergunta)) {
                            $usuario_id = $id;
                            $pergunta_seguranca = $pergunta;
                            $etapa = "pergunta";
                        } else {
                            $email_err = "Este usuário não possui pergunta de segurança cadastrada. Entre em contato com o suporte.";
                        }
                    } else {
                        $email_err = "Nenhuma conta encontrada com este e-mail.";
                    }
                }
                mysqli_stmt_close($stmt);
            }
        }
    }
    // Etapa 2: Verificar resposta da pergunta
    elseif ($etapa == "pergunta") {
        $usuario_id = isset($_POST["usuario_id"]) ? intval($_POST["usuario_id"]) : null;
        $resposta = isset($_POST["resposta"]) ? trim($_POST["resposta"]) : "";
        
        if (empty($resposta)) {
            $resposta_err = "Por favor, insira a resposta.";
        } else {
            // Busca a resposta correta
            $sql = "SELECT resposta_seguranca, pergunta_seguranca FROM usuarios WHERE id = ?";
            if ($stmt = mysqli_prepare($link, $sql)) {
                mysqli_stmt_bind_param($stmt, "i", $usuario_id);
                
                if (mysqli_stmt_execute($stmt)) {
                    mysqli_stmt_bind_result($stmt, $resposta_hash, $pergunta);
                    if (mysqli_stmt_fetch($stmt)) {
                        $pergunta_seguranca = $pergunta;
                        // Verifica a resposta (case-insensitive)
                        if (password_verify(strtolower($resposta), $resposta_hash)) {
                            $etapa = "nova_senha";
                        } else {
                            $resposta_err = "Resposta incorreta.";
                        }
                    }
                }
                mysqli_stmt_close($stmt);
            }
        }
    }
    // Etapa 3: Definir nova senha
    elseif ($etapa == "nova_senha") {
        $usuario_id = isset($_POST["usuario_id"]) ? intval($_POST["usuario_id"]) : null;
        $nova_senha = isset($_POST["nova_senha"]) ? trim($_POST["nova_senha"]) : "";
        $confirmar_senha = isset($_POST["confirmar_senha"]) ? trim($_POST["confirmar_senha"]) : "";
        
        if (empty($nova_senha)) {
            $nova_senha_err = "Por favor, insira uma nova senha.";
        } elseif (strlen($nova_senha) < MIN_LENGTH_SENHA) {
            $nova_senha_err = "A senha deve ter pelo menos " . MIN_LENGTH_SENHA . " caracteres.";
        }
        
        if (empty($confirmar_senha)) {
            $confirmar_senha_err = "Por favor, confirme a senha.";
        } elseif ($nova_senha != $confirmar_senha) {
            $confirmar_senha_err = "As senhas não coincidem.";
        }
        
        if (empty($nova_senha_err) && empty($confirmar_senha_err)) {
            // Atualiza a senha
            $sql = "UPDATE usuarios SET senha = ? WHERE id = ?";
            if ($stmt = mysqli_prepare($link, $sql)) {
                mysqli_stmt_bind_param($stmt, "si", $param_senha, $usuario_id);
                $param_senha = password_hash($nova_senha, PASSWORD_DEFAULT);
                
                if (mysqli_stmt_execute($stmt)) {
                    header("location: login.php?senha_alterada=sucesso");
                    exit();
                } else {
                    echo "Ops! Algo deu errado. Por favor, tente novamente mais tarde.";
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
    <title>Recuperação de Senha - Sistema de Autenticação</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="form_style.css">
</head>
<body>
    <div class="container">
        <div class="form-wrapper">
            <h2>Recuperação de Senha</h2>
            
            <?php if ($etapa == "email"): ?>
                <p>Digite seu e-mail para iniciar a recuperação de senha.</p>
                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" id="formRecuperacao">
                    <input type="hidden" name="etapa" value="email">
                    <div class="form-group <?php echo (!empty($email_err)) ? 'has-error' : ''; ?>">
                        <label>E-mail</label>
                        <input type="email" name="email" class="form-control" value="<?php echo $email; ?>" required>
                        <span class="help-block"><?php echo $email_err; ?></span>
                    </div>
                    <div class="form-group">
                        <input type="submit" class="btn btn-primary" value="Continuar">
                        <a href="login.php" class="btn btn-default">Voltar ao Login</a>
                    </div>
                </form>
                
            <?php elseif ($etapa == "pergunta"): ?>
                <p>Responda à sua pergunta de segurança:</p>
                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" id="formPergunta">
                    <input type="hidden" name="etapa" value="pergunta">
                    <input type="hidden" name="usuario_id" value="<?php echo $usuario_id; ?>">
                    <div class="form-group">
                        <label>Pergunta de Segurança</label>
                        <p class="pergunta-seguranca"><?php echo htmlspecialchars($pergunta_seguranca); ?></p>
                    </div>
                    <div class="form-group <?php echo (!empty($resposta_err)) ? 'has-error' : ''; ?>">
                        <label>Resposta</label>
                        <input type="text" name="resposta" class="form-control" required>
                        <span class="help-block"><?php echo $resposta_err; ?></span>
                    </div>
                    <div class="form-group">
                        <input type="submit" class="btn btn-primary" value="Verificar">
                        <a href="recuperacao.php" class="btn btn-default">Voltar</a>
                    </div>
                </form>
                
            <?php elseif ($etapa == "nova_senha"): ?>
                <p>Defina sua nova senha:</p>
                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" id="formNovaSenha">
                    <input type="hidden" name="etapa" value="nova_senha">
                    <input type="hidden" name="usuario_id" value="<?php echo $usuario_id; ?>">
                    <div class="form-group <?php echo (!empty($nova_senha_err)) ? 'has-error' : ''; ?>">
                        <label>Nova Senha</label>
                        <input type="password" name="nova_senha" class="form-control" id="nova_senha" required minlength="<?php echo MIN_LENGTH_SENHA; ?>">
                        <span class="help-block"><?php echo $nova_senha_err; ?></span>
                        <small class="form-text">Mínimo de <?php echo MIN_LENGTH_SENHA; ?> caracteres</small>
                    </div>
                    <div class="form-group <?php echo (!empty($confirmar_senha_err)) ? 'has-error' : ''; ?>">
                        <label>Confirmar Nova Senha</label>
                        <input type="password" name="confirmar_senha" class="form-control" id="confirmar_senha" required>
                        <span class="help-block"><?php echo $confirmar_senha_err; ?></span>
                    </div>
                    <div class="form-group">
                        <input type="submit" class="btn btn-primary" value="Alterar Senha">
                        <a href="recuperacao.php" class="btn btn-default">Cancelar</a>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Validação frontend para nova senha
        <?php if ($etapa == "nova_senha"): ?>
        document.getElementById('formNovaSenha').addEventListener('submit', function(e) {
            const novaSenha = document.getElementById('nova_senha').value;
            const confirmarSenha = document.getElementById('confirmar_senha').value;
            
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

        document.getElementById('confirmar_senha').addEventListener('input', function() {
            const novaSenha = document.getElementById('nova_senha').value;
            const confirmarSenha = this.value;
            
            if (confirmarSenha && novaSenha !== confirmarSenha) {
                this.setCustomValidity('As senhas não coincidem.');
            } else {
                this.setCustomValidity('');
            }
        });
        <?php endif; ?>
    </script>
</body>
</html>

