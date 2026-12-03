<?php

session_start();
require_once "config.php";
if (isset($_POST["register"])){
    $name=$_POST["name"];
    $email=$_POST["email"];
    $rawPassword=$_POST["password"];
    $passwordVerification=$_POST["con-password"];

    if ($rawPassword!=$passwordVerification){
        $_SESSION["password_error"]="Senhas não condizem.";
        $_SESSION["active_form"] = "register";
    }else{
        $password=password_hash($_POST["password"], PASSWORD_DEFAULT);
        $checkEmail = $conn->query("SELECT email FROM usuarios WHERE email = '$email'");
        if ($checkEmail->num_rows>0){
            $_SESSION["register_error"]="E-mail já está registrado!";
            $_SESSION["active_form"] = "register";
        }else{
            $conn->query("INSERT INTO usuarios(name,email,password) VALUES (
            '$name','$email','$password')");
        }
    }

    header("Location: loginCadastroPage.php");
    exit();
}

if (isset($_POST["login"])){
    $email=$_POST["email"];
    $password=$_POST["password"];

    $result = $conn->query("SELECT * FROM usuarios WHERE email = '$email'");
    if ($result->num_rows>0){
        $user=$result->fetch_assoc();
        if (password_verify($password, $user["password"])){
            $_SESSION["name"]=$user["name"];
            $_SESSION["email"]=$user["email"];
            header("Location: uploadPage.php");
            exit();
        }
    }

    $_SESSION["login_error"]="E-mail ou senha incorreta.";
    $_SESSION["active_form"]="login";
    header("Location: login-e-cadastro.php");
    exit();
}

?>