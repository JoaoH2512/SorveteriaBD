<?php
session_start();
require_once "php/conexao.php";

// Buscar produtos do banco
$stmt = $pdo->query("SELECT * FROM produtos ORDER BY id ASC");
$produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="css/style.css">
  <title>Loja de Sorvetes</title>
</head>
<body>
<header>
  <h1>🍦 Loja de Sorvetes</h1>
  <nav>
    <?php if (isset($_SESSION['usuario_id'])): ?>
      <span>Olá, <?php echo htmlspecialchars($_SESSION['usuario_nome']); ?>!</span>
      <a href="php/logout.php"><button>Sair</button></a>
    <?php else: ?>
      <a href="php/login.php"><button>Login</button></a>
    <?php endif; ?>
  </nav>
</header>

<div class="container">
  <h2>Nossos Sorvetes</h2>

  <div class="produtos">
    <?php foreach ($produtos as $p): ?>
      <div class="card">
        <img src="imgs/<?php echo htmlspecialchars($p['imagem']); ?>" 
             alt="Imagem de <?php echo htmlspecialchars($p['nome']); ?>">
        <h3><?php echo htmlspecialchars($p['nome']); ?></h3>
        <p>R$ <?php echo number_format($p['preco'], 2, ',', '.'); ?></p>

        <?php if (isset($_SESSION['usuario_tipo']) && $_SESSION['usuario_tipo'] === 'consumidor'): ?>
          <a href="php/consumidor.php?adicionar=<?php echo $p['id']; ?>">
            <button>Adicionar ao carrinho</button>
          </a>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<footer class="footer">
  <p>© <?php echo date("Y"); ?> Loja de Sorvetes</p>
</footer>
</body>
</html>
