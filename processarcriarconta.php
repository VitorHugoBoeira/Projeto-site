<?php

//conexão com banco de dados
$host = 'localhost';
$usuario = 'root';
$senha = '123456';
$banco = 'projeto';

$conexao = mysqli_connect($host, $usuario, $senha, $banco);

if(!$conexao){
    die("Falha na conexão com o banco de dados" . mysqli_connect_error());
}

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    $usuario = $_POST['novousuario'];
    $email = $_POST['email'];
    $senha = $_POST['criarsenha'];
    $confirmarsenha = $_POST['confirmarsenha'];
    }
    
$query = "SELECT usuario FROM usuarios WHERE usuario = '$usuario'"; //procura no banco de dados o nome do usuario
$resultado = mysqli_query($conexao, $query);

if (mysqli_num_rows($resultado) > 0){
    header('Location: criar_conta.html?usuario_já_existe');
}
else{
    if ($senha === $confirmarsenha){
    $query = "INSERT INTO usuarios (usuario, senha, email) VALUES ('$usuario', '$senha', '$email')";
    
    if (mysqli_query($conexao,$query)){
        header('Location: contacriadasucesso.html');
    }
    else{
        echo "ERRO:" . $query . "" . mysqli_error($conexao);
    }
}
 else{header('Location: criar_conta.html?erro=senhas_não_coencidem');
        exit();
 }
}
?>