<?php
// 1. Inicia a Sessão (Obrigatório em todas as páginas)
session_start();

// 2. Se não estiver logado, chuta de volta para o login
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
}

// 3. Conecta no Banco
require_once "config.php";

// 4. LÓGICA DE COMPRA (Se clicar no botão comprar)
if(isset($_GET['comprar_id'])){
    $nome_prod = $_GET['nome_prod'];
    $id_user = $_SESSION["id"];
    
    // Salva o pedido no banco
    $sql_pedido = "INSERT INTO pedidos (id_usuario, produto_nome, status) VALUES ('$id_user', '$nome_prod', 'Em Preparo')";
    
    if(mysqli_query($link, $sql_pedido)){
        echo "<script>alert('Pedido realizado com sucesso!'); window.location='pedidos.php';</script>";
    } else {
        echo "Erro: " . mysqli_error($link);
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cardápio - Joselito Entregas</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Estilo das Abas de Navegação */
        .navbar { background-color: #333; overflow: hidden; margin-bottom: 20px; border-radius: 5px; }
        .navbar a { float: left; display: block; color: white; text-align: center; padding: 14px 16px; text-decoration: none; }
        .navbar a:hover { background-color: #ddd; color: black; }
        .navbar a.active { background-color: #04AA6D; color: white; }
        .user-info { float: right; color: white; padding: 14px 16px; }
        
        /* Estilo dos Produtos */
        .card { border: 1px solid #ddd; padding: 15px; margin-bottom: 10px; border-radius: 5px; background: #fff; display: flex; justify-content: space-between; align-items: center; }
        .btn-comprar { background-color: #28a745; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; }
        .btn-comprar:hover { background-color: #218838; }
    </style>
</head>
<body>
    <div class="container">
        
        <div class="navbar">
            <a href="produtos.php" class="active">🍔 Cardápio</a>
            <a href="pedidos.php">📦 Meus Pedidos</a>
            <div class="user-info">Olá, <?php echo htmlspecialchars($_SESSION["nome"]); ?> | <a href="logout.php" style="color: #ff6b6b;">Sair</a></div>
        </div>

        <h2>O que vamos pedir hoje?</h2>
        
        <?php
        // Lista os produtos do banco
        $sql = "SELECT * FROM produtos";
        $result = mysqli_query($link, $sql);
        
        if($result){
            while($row = mysqli_fetch_assoc($result)){
                echo "<div class='card'>";
                echo "<div>";
                echo "<h3>" . $row['nome'] . "</h3>";
                echo "<p>" . $row['descricao'] . "</p>";
                echo "<strong style='color: green;'>R$ " . $row['preco'] . "</strong>";
                echo "</div>";
                // Botão que envia o pedido via URL (GET)
                echo "<a href='produtos.php?comprar_id=".$row['id']."&nome_prod=".$row['nome']."' class='btn-comprar'>+ Comprar</a>";
                echo "</div>";
            }
        }
        
session_start();
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
}
require_once "config.php";

// Lógica de Compra
if(isset($_GET['comprar_nome'])){
    $prod_nome = $_GET['comprar_nome'];
    $user_id = $_SESSION["id"];
    
    // Insere pedido
    $sql = "INSERT INTO pedidos (id_usuario, produto_nome) VALUES ('$user_id', '$prod_nome')";
    if(mysqli_query($link, $sql)){
        echo "<script>alert('Pedido Confirmado!'); window.location='pedidos.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cardápio Joselito</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* CSS Extra para a Loja */
        .navbar { background: #333; overflow: hidden; margin-bottom: 20px; border-radius: 5px; }
        .navbar a { float: left; color: white; text-align: center; padding: 14px 16px; text-decoration: none; }
        .navbar a:hover { background: #ddd; color: black; }
        .navbar .sair { float: right; background: #d9534f; }
        
        .grid-produtos { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px; }
        .card { border: 1px solid #ddd; padding: 20px; background: white; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); text-align: center; }
        .btn-comprar { display: block; background: #28a745; color: white; padding: 10px; margin-top: 10px; text-decoration: none; border-radius: 5px; font-weight: bold; }
        .btn-comprar:hover { background: #218838; }
        .preco { font-size: 1.2em; color: #28a745; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <div class="navbar">
            <a href="welcome.php">👤 Perfil</a>
            <a href="produtos.php" style="background: #04AA6D;">🍔 Cardápio</a>
            <a href="pedidos.php">📦 Meus Pedidos</a>
            <a href="logout.php" class="sair">Sair</a>
        </div>

        <h2>Cardápio de Entregas</h2>
        <div class="grid-produtos">
            <?php
            $sql = "SELECT * FROM produtos";
            $result = mysqli_query($link, $sql);
            while($row = mysqli_fetch_assoc($result)){
                echo '<div class="card">';
                echo '<h3>'.$row['nome'].'</h3>';
                echo '<p>'.$row['descricao'].'</p>';
                echo '<p class="preco">R$ '.$row['preco'].'</p>';
                echo '<a href="produtos.php?comprar_nome='.$row['nome'].'" class="btn-comprar">Comprar Agora</a>';
                echo '</div>';
            }
            ?>
        </div>
    </div>
</body>
</html>
    </div>
</body>
</html>rgba(53, 42, 42, 1)