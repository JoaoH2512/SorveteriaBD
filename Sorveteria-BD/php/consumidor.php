<?php
require_once "auth.php";
require_once "conexao.php";
session_start();
verificarLogin("consumidor");

// Define idioma padrão
if (!isset($_SESSION['lang'])) {
    $_SESSION['lang'] = 'pt';
}
$lang = $_SESSION['lang'];

// Textos
$textos = [
    'pt' => [
        'title' => "Área do Cliente",
        'welcome' => "Bem-vindo",
        'sucesso' => "Compra realizada com sucesso!",
        'total_carrinho' => "Total de produtos no carrinho",
        'produtos_disponiveis' => "Produtos Disponíveis",
        'adicionar' => "Adicionar ao carrinho",
        'seu_carrinho' => "Seu Carrinho",
        'remover' => "Remover",
        'comprar' => "Comprar",
        'carrinho_vazio' => "Carrinho vazio.",
        'voltar' => "Voltar à Loja",
        'sair' => "Sair"
    ],
    'en' => [
        'title' => "Customer Area",
        'welcome' => "Welcome",
        'sucesso' => "Purchase completed successfully!",
        'total_carrinho' => "Total items in cart",
        'produtos_disponiveis' => "Available Products",
        'adicionar' => "Add to cart",
        'seu_carrinho' => "Your Cart",
        'remover' => "Remove",
        'comprar' => "Checkout",
        'carrinho_vazio' => "Cart is empty.",
        'voltar' => "Back to Store",
        'sair' => "Logout"
    ]
];

// Inicializa carrinho se não existir
if (!isset($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = [];
}

// Buscar produtos do banco
$stmt = $pdo->query("SELECT * FROM produtos ORDER BY id ASC");
$produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Adicionar produto ao carrinho
if (isset($_GET['adicionar'])) {
    $produto_id = $_GET['adicionar'];
    if (isset($_SESSION['carrinho'][$produto_id])) {
        $_SESSION['carrinho'][$produto_id]++;
    } else {
        $_SESSION['carrinho'][$produto_id] = 1;
    }
    header("Location: consumidor.php");
    exit;
}

// Remover produto do carrinho
if (isset($_GET['remover'])) {
    $produto_id = $_GET['remover'];
    if (isset($_SESSION['carrinho'][$produto_id])) {
        $_SESSION['carrinho'][$produto_id]--;
        if ($_SESSION['carrinho'][$produto_id] <= 0) {
            unset($_SESSION['carrinho'][$produto_id]);
        }
    }
    header("Location: consumidor.php");
    exit;
}

// Finalizar compra
if (isset($_POST['finalizar']) && !empty($_SESSION['carrinho'])) {
    if (!isset($_SESSION['usuario_id'])) {
        die("Erro: usuário não logado corretamente!");
    }

    $total = 0;
    foreach ($_SESSION['carrinho'] as $produto_id => $quantidade) {
        $stmt = $pdo->prepare("SELECT preco FROM produtos WHERE id = ?");
        $stmt->execute([$produto_id]);
        $preco = $stmt->fetchColumn();
        $total += $preco * $quantidade;
    }

    // Inserir venda
    $stmt = $pdo->prepare("INSERT INTO vendas (usuario_id, total) VALUES (?, ?)");
    $stmt->execute([$_SESSION['usuario_id'], $total]);
    $venda_id = $pdo->lastInsertId();

    // Inserir itens da venda
    foreach ($_SESSION['carrinho'] as $produto_id => $quantidade) {
        $stmt = $pdo->prepare("SELECT preco FROM produtos WHERE id = ?");
        $stmt->execute([$produto_id]);
        $preco = $stmt->fetchColumn();

        $stmt = $pdo->prepare("INSERT INTO itens_venda (venda_id, produto_id, quantidade, preco_unitario) VALUES (?, ?, ?, ?)");
        $stmt->execute([$venda_id, $produto_id, $quantidade, $preco]);
    }

    $_SESSION['carrinho'] = []; // Limpar carrinho
    header("Location: consumidor.php?compra=sucesso");
    exit;
}

$total_itens = !empty($_SESSION['carrinho']) ? array_sum($_SESSION['carrinho']) : 0;
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="../css/style.css">
    <title><?php echo $textos[$lang]['title']; ?></title>
    <style>
        .lang-btn {
          position: fixed;
          top: 10px;
          right: 10px;
          background: #0d6efd;
          color: #fff;
          border: none;
          padding: 8px 12px;
          cursor: pointer;
          border-radius: 8px;
        }
    </style>
</head>
<body>
<div class="container">
    <h1><?php echo $textos[$lang]['welcome']; ?>, <?php echo $_SESSION['usuario_nome']; ?>!</h1>

    <?php if (isset($_GET['compra']) && $_GET['compra'] === 'sucesso'): ?>
        <p style="color:green;"><?php echo $textos[$lang]['sucesso']; ?></p>
    <?php endif; ?>

    <p><?php echo $textos[$lang]['total_carrinho']; ?>: <?php echo $total_itens; ?></p>

    <h2><?php echo $textos[$lang]['produtos_disponiveis']; ?></h2>
    <div class="produtos">
        <?php foreach ($produtos as $p): ?>
            <div class="card">
                <img src="../imgs/<?php echo $p['imagem']; ?>" alt="<?php echo $p['nome']; ?>">
                <h3><?php echo $p['nome']; ?></h3>
                <p>R$ <?php echo number_format($p['preco'], 2, ',', '.'); ?></p>
                <a href="consumidor.php?adicionar=<?php echo $p['id']; ?>">
                    <button><?php echo $textos[$lang]['adicionar']; ?></button>
                </a>
            </div>
        <?php endforeach; ?>
    </div>

    <h2><?php echo $textos[$lang]['seu_carrinho']; ?></h2>
    <?php if (!empty($_SESSION['carrinho'])): ?>
        <ul>
            <?php foreach ($_SESSION['carrinho'] as $produto_id => $quantidade): ?>
                <?php 
                $key = array_search($produto_id, array_column($produtos, 'id'));
                $produto = $produtos[$key]; 
                ?>
                <li>
                    <?php echo $produto['nome']; ?> - <?php echo $quantidade; ?> unidade(s) 
                    <a href="consumidor.php?remover=<?php echo $produto_id; ?>"><button><?php echo $textos[$lang]['remover']; ?></button></a>
                </li>
            <?php endforeach; ?>
        </ul>
        <form method="POST">
            <button type="submit" name="finalizar"><?php echo $textos[$lang]['comprar']; ?></button>
        </form>
    <?php else: ?>
        <p><?php echo $textos[$lang]['carrinho_vazio']; ?></p>
    <?php endif; ?>

    <a href="../index.php"><button><?php echo $textos[$lang]['voltar']; ?></button></a> 
    <a href="logout.php"><button><?php echo $textos[$lang]['sair']; ?></button></a>
</div>

<!-- Botão de troca de idioma -->
<form method="post" action="lang.php">
  <button type="submit" class="lang-btn">
    <?php echo ($lang === 'pt') ? 'EN' : 'PT'; ?>
  </button>
</form>

</body>
</html>
