<?php
session_start();
require_once "conexao.php";

// Define idioma padrão
if (!isset($_SESSION['lang'])) {
    $_SESSION['lang'] = 'pt';
}
$lang = $_SESSION['lang'];

// Textos
$textos = [
    'pt' => [
        'title' => "Login",
        'login' => "Login",
        'email' => "Email",
        'senha' => "Senha",
        'entrar' => "Entrar",
        'erro' => "Email ou senha incorretos!",
        'cadastro_link' => "Cadastre-se"
    ],
    'en' => [
        'title' => "Login",
        'login' => "Login",
        'email' => "Email",
        'senha' => "Password",
        'entrar' => "Sign In",
        'erro' => "Incorrect email or password!",
        'cadastro_link' => "Register"
    ]
];

// Login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($usuario && password_verify($senha, $usuario['senha'])) {
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['usuario_nome'] = $usuario['nome'];
        $_SESSION['usuario_tipo'] = $usuario['tipo']; // 'consumidor' ou 'adm'

        if ($usuario['tipo'] === 'adm') {
            header("Location: adm.php");
        } else {
            header("Location: consumidor.php");
        }
        exit;
    } else {
        $erro = $textos[$lang]['erro'];
    }
}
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
        .cadastro-btn {
            display: inline-block;
            background: #6c757d;
            color: #fff;
            border: none;
            padding: 10px 15px;
            cursor: pointer;
            border-radius: 8px;
            text-align: center;
            text-decoration: none;
            width: auto;
        }
        .cadastro-btn:hover {
            background: #5a6268;
        }
        button[type="submit"] {
            background: #ff5c78;
            color: #fff;
            border: none;
            padding: 10px 15px;
            cursor: pointer;
            border-radius: 8px;
        }
        button[type="submit"]:hover {
            background: #e83e8c;
        }
        .form-actions {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 20px;
        }
        .container {
            text-align: center;
        }
        form {
            display: inline-block;
            text-align: left;
        }
    </style>
</head>
<body>
<div class="container">
    <h1><?php echo $textos[$lang]['login']; ?></h1>

    <?php if(isset($erro)) echo "<p style='color:red;'>$erro</p>"; ?>

    <form method="POST">
        <label><?php echo $textos[$lang]['email']; ?>:</label><br>
        <input type="email" name="email" required><br><br>

        <label><?php echo $textos[$lang]['senha']; ?>:</label><br>
        <input type="password" name="senha" required><br><br>

        <div class="form-actions">
            <button type="submit"><?php echo $textos[$lang]['entrar']; ?></button>
            <a href="cadastro.php" class="cadastro-btn">
                <?php echo $textos[$lang]['cadastro_link']; ?>
            </a>
        </div>
    </form>
</div>

<!-- Botão de troca de idioma -->
<form method="post" action="lang.php">
  <button type="submit" class="lang-btn">
    <?php echo ($lang === 'pt') ? 'EN' : 'PT'; ?>
  </button>
</form>

</body>
</html>