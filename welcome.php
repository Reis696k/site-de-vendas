<?php
require_once "config.php";

// Verifica se o usuário está logado
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login.php");
    exit();
}

// Busca informações atualizadas do usuário
$sql = "SELECT nome, email, data_cadastro FROM usuarios WHERE id = ?";
$nome_usuario = $_SESSION["nome"];
$email_usuario = $_SESSION["email"];
$data_cadastro = "";

if ($stmt = mysqli_prepare($link, $sql)) {
    mysqli_stmt_bind_param($stmt, "i", $param_id);
    $param_id = $_SESSION["id"];
    
    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_bind_result($stmt, $nome, $email, $data_cad);
        mysqli_stmt_fetch($stmt);
        $nome_usuario = $nome;
        $email_usuario = $email;
        $data_cadastro = $data_cad;
    }
    mysqli_stmt_close($stmt);
}
mysqli_close($link);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistema de Autenticação</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="form_style.css">
</head>
<body>
    <div class="container">
        <div class="dashboard-wrapper">
            <div class="dashboard-header">
                <h1>Bem-vindo, <strong><?php echo htmlspecialchars($nome_usuario); ?></strong>!</h1>
                <a href="logout.php" class="btn btn-danger">Sair</a>
            </div>
            
            <div class="dashboard-content">
                <div class="dashboard-card">
                    <h3>Informações da Conta</h3>
                    <div class="info-group">
                        <label>Nome:</label>
                        <span><?php echo htmlspecialchars($nome_usuario); ?></span>
                    </div>
                    <div class="info-group">
                        <label>E-mail:</label>
                        <span><?php echo htmlspecialchars($email_usuario); ?></span>
                    </div>
                    <div class="info-group">
                        <label>Data de Cadastro:</label>
                        <span><?php echo date('d/m/Y H:i', strtotime($data_cadastro)); ?></span>
                    </div>
                </div>
                <br><hr><br>
<h3>Acesso Rápido:</h3>
<div style="display: flex; gap: 15px; margin-top: 10px;">
    <a href="produtos.php" style="background: #28a745; color: white; padding: 15px 25px; text-decoration: none; border-radius: 5px; flex: 1; text-align: center; font-weight: bold;">
        🍔 Ir para o Cardápio
    </a>
    <a href="pedidos.php" style="background: #007bff; color: white; padding: 15px 25px; text-decoration: none; border-radius: 5px; flex: 1; text-align: center; font-weight: bold;">
        📦 Ver Meus Pedidos
    </a>
</div>
                <div class="dashboard-actions">
                    <a href="perfil.php" class="btn btn-primary">Editar Perfil</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

