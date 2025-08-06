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

if ($_SERVER['REQUEST_METHOD']){
    $usuario = $_POST['nome_usuario'];
    $senha = $_POST['senha_secreta'];
}

$query = "SELECT usuario FROM usuarios WHERE usuario ='$usuario'";
$resultado = mysqli_query($conexao, $query);

if (mysqli_num_rows($resultado) > 0){
    $query = "SELECT usuario, senha FROM usuarios WHERE usuario ='$usuario' AND senha ='$senha'";
    $resultado = mysqli_query($conexao,$query);
    if (mysqli_num_rows($resultado) > 0){

        $_SESSION['usuario_logado'] = $usuario;
        header('Location: dashboard.php');
        exit();
    }
    else{
        header('Location: painel_login.html?errosenha');
    }
}
else{
        header('Location: painel_login.html?errousuario');
    }
?>