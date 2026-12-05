<?php

session_start();

$errors=[
    "login" => $_SESSION["login_error"] ?? "",
    "register" => $_SESSION["register_error"] ?? "",
    "password" => $_SESSION["password_error"] ?? ""
];
$activeForm=$_SESSION["active_form"] ?? "login";

session_unset();

function showError($error){
    return !empty($error) ? "<p class='error-message'>$error</p>" : '';
}

function isActiveForm($formName,$activeForm){
    return $formName===$activeForm ? "active" : '';
}

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aprenda+ - Login</title>
    <link rel="stylesheet" href="styleOld.css">
</head>
<body>
    <main class="main-login">
        <section class="coluna-esquerda">
            <h2>Crie sua conta e começe a aprender hoje!</h2>
            <img src="img/tela-inicial.png" alt="menina-estudando">
        </section>
        <section class="coluna-direita">
            <div class="form-box <?= isActiveForm('login', $activeForm); ?>" id="login-form">
                <form action="loginCadastro.php" method="post">
                    <h2>Iniciar sessão</h2>
                    <p>Faça login para continuar aprendendo</p>
                    <?= showError($errors["login"]); ?>
                    <input type="email" name="email" placeholder="E-mail" required>
                    <input type="password" name="password" placeholder="Senha" required>
                    <button type="submit" name="login">Entrar</button>
                    <p>Não tem uma conta? <a href="#" onclick="mostrarForm('register-form')">Criar conta</a></p>
                </form>
            </div>
            <div class="form-box <?= isActiveForm('register', $activeForm); ?>" id="register-form">
                <form action="loginCadastro.php" method="post">
                    <h2>Cadastre-se</h2>
                    <p>Crie sua conta no aprenda+ e inicie sua jornada de aprendizado.</p>
                    <?= showError($errors["register"]); ?>
                    <input type="text" name="name" placeholder="Nome Completo" required>
                    <input type="email" name="email" placeholder="E-mail" required>
                    <input type="password" name="password" placeholder="Crie uma senha" required>
                    <input type="password" name="con-password" placeholder="Confirme sua senha">
                    <?= showError($errors["password"]); ?>
                    <button type="submit" name="register">Cadastre-se</button>
                    <p>Já tem uma conta? <a href="#" onclick="mostrarForm('login-form')">Entrar</a></p>
                </form>
            </div>
            <a href="index.html">Voltar a página principal</a>
        </section>
    </main>
    <script src="script.js"></script>
</body>
</html>