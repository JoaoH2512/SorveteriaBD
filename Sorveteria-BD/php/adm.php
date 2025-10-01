<?php
require_once "auth.php";
verificarLogin("adm");
session_start();

// Define idioma padrão
if (!isset($_SESSION['lang'])) {
    $_SESSION['lang'] = 'pt';
}

// Textos em ambos idiomas
$textos = [
    'pt' => [
        'title' => "Painel do ADM",
        'welcome' => "Bem-vindo",
        'produtos' => "Gerenciar Produtos",
        'vendas' => "Gerenciar Vendas",
        'sair' => "Sair",
    ],
    'en' => [
        'title' => "Admin Panel",
        'welcome' => "Welcome",
        'produtos' => "Manage Products",
        'vendas' => "Manage Sales",
        'sair' => "Logout",
    ]
];

$lang = $_SESSION['lang'];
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
  <h1><?php echo $textos[$lang]['title']; ?></h1>
  <p><?php echo $textos[$lang]['welcome']; ?>, <?php echo $_SESSION['usuario_nome']; ?>!</p>

  <ul>
    <li><a href="produtos.php"><button><?php echo $textos[$lang]['produtos']; ?></button></a></li>
    <li><a href="vendas.php"><button><?php echo $textos[$lang]['vendas']; ?></button></a></li>
    <li><a href="logout.php"><button><?php echo $textos[$lang]['sair']; ?></button></a></li>
  </ul>
</div>

<!-- Botão de troca de idioma -->
<form method="post" action="lang.php">
  <button type="submit" class="lang-btn">
    <?php echo ($lang === 'pt') ? 'EN' : 'PT'; ?>
  </button>
</form>

</body>
</html>
