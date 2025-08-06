<?php

$host = 'localhost';
$usuario = 'root';
$senha = '123456';
$banco = 'projeto';

$conexao = mysqli_connect($host, $usuario, $senha, $banco);

if(!$conexao){
    die("Falha na conexão com o banco de dados" . mysqli_connect_error());
}

session_start();

if ($_SERVER['REQUEST_METHOD']){
    $email = $_POST['email'];
    $novasenha = $_POST['nova_senha'];
    $confirmarsenhanova = $_POST['confirmar_nova_senha'];
}

$query = "SELECT email FROM usuarios WHERE email = '$email'";
$resultado = mysqli_query($conexao,$query);

if (mysqli_num_rows($resultado) > 0){
    if($novasenha === $confirmarsenhanova){
        $query = "UPDATE usuarios SET senha = '$novasenha' WHERE email = '$email'";
        if(mysqli_query($conexao, $query)){
        header('Location: painel_login.html');
        exit;
        }
    }
    else{
        header('Location: alterarsenha.html?erro:Senhas_não_coincidem');
    }
}
else{
    header('Location: alterarsenha.html?erro:email_não_encontrado');
}


?>