<?php
session_start();

// Se já existe um idioma salvo, inverte quando clicar
if (isset($_SESSION['lang']) && $_SESSION['lang'] === 'pt') {
    $_SESSION['lang'] = 'en';
} else {
    $_SESSION['lang'] = 'pt';
}

// Redireciona de volta para a página anterior
header("Location: " . $_SERVER['HTTP_REFERER']);
exit;
