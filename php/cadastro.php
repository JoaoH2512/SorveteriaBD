<?php
require_once "conexao.php";
session_start();

// Define idioma padrão
if (!isset($_SESSION['lang'])) {
    $_SESSION['lang'] = 'pt';
}

$lang = $_SESSION['lang'];

// Textos em ambos idiomas
$textos = [
    'pt' => [
        'title' => "Cadastro",
        'cadastro_usuario' => "Cadastro de Usuário",
        'erro_senha' => "As senhas não conferem.",
        'erro_email' => "Email já cadastrado.",
        'nome' => "Nome",
        'email' => "Email",
        'senha' => "Senha",
        'confirmar_senha' => "Confirmar Senha",
        'cadastrar' => "Cadastrar",
        'ja_tem_conta' => "Já tem conta?",
        'entrar' => "Entrar"
    ],
    'en' => [
        'title' => "Sign Up",
        'cadastro_usuario' => "User Registration",
        'erro_senha' => "Passwords do not match.",
        'erro_email' => "Email already registered.",
        'nome' => "Name",
        'email' => "Email",
        'senha' => "Password",
        'confirmar_senha' => "Confirm Password",
        'cadastrar' => "Sign Up",
        'ja_tem_conta' => "Already have an account?",
        'entrar' => "Login"
    ]
];

// Lógica de cadastro
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $senha = $_POST['senha'];
    $senha2 = $_POST['senha2'];

    if ($senha !== $senha2) {
        $erro = $textos[$lang]['erro_senha'];
    } else {
        $sql = "SELECT id FROM usuarios WHERE email = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$email]);

        if ($stmt->rowCount() > 0) {
            $erro = $textos[$lang]['erro_email'];
        } else {
            $hash = password_hash($senha, PASSWORD_DEFAULT);
            $sql2 = "INSERT INTO usuarios (nome, email, senha, tipo) VALUES (?, ?, ?, 'consumidor')";
            $stmt2 = $pdo->prepare($sql2);
            $stmt2->execute([$nome, $email, $hash]);
            header("Location: login.php");
            exit;
        }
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
  </style>
</head>
<body>
  <div class="container">
    <h2><?php echo $textos[$lang]['cadastro_usuario']; ?></h2>
    <?php if (!empty($erro)) echo "<p style='color:red;'>$erro</p>"; ?>
    
    <form method="POST">
      <input type="text" name="nome" placeholder="<?php echo $textos[$lang]['nome']; ?>" required><br><br>
      <input type="email" name="email" placeholder="<?php echo $textos[$lang]['email']; ?>" required><br><br>
      <input type="password" name="senha" placeholder="<?php echo $textos[$lang]['senha']; ?>" required><br><br>
      <input type="password" name="senha2" placeholder="<?php echo $textos[$lang]['confirmar_senha']; ?>" required><br><br>
      <button type="submit"><?php echo $textos[$lang]['cadastrar']; ?></button>
    </form>

    <p><?php echo $textos[$lang]['ja_tem_conta']; ?> <a href="login.php"><?php echo $textos[$lang]['entrar']; ?></a></p>
  </div>

  <!-- Botão de troca de idioma -->
  <form method="post" action="lang.php">
    <button type="submit" class="lang-btn">
      <?php echo ($lang === 'pt') ? 'EN' : 'PT'; ?>
    </button>
  </form>
</body>
</html>
