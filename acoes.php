<?php 
session_start();
require 'conexao.php';

//serve para verificar se um formulário foi enviado — ou seja, se o botão ou campo chamado "create_usuario" foi enviado via método POST.

//$_POST → é uma superglobal do PHP que contém todos os dados enviados por um formulário com o método POST.
//Exemplo: se o formulário tiver campos como nome, e-mail, senha, etc., eles ficam disponíveis dentro de $_POST.

//isset() → é uma função que verifica se uma variável existe e não é nula.

//$_POST['create_usuario'] → acessa o valor do campo ou botão com o nome create_usuario.

//Se o formulário foi enviado (ou o botão chamado create_usuario foi clicado), execute o código dentro das chaves {}

if (isset($_POST['create_usuario'])) {
    $nome = mysqli_real_escape_string($conexao, trim($_POST['nome'])); //trim - serve para retirar o espaço da string
    $email = mysqli_real_escape_string($conexao, trim($_POST['email']));
    $data_nascimento = mysqli_real_escape_string($conexao, trim($_POST['data_nascimento']));
    $senha = isset($_POST['senha']) ? mysqli_real_escape_string($conexao, password_hash(trim($_POST['senha']), PASSWORD_DEFAULT)) : '';

    $sql = "INSERT INTO usuarios_d (nome, email, data_nascimento, senha) VALUES ('$nome','$email','$data_nascimento','$senha')";

    mysqli_query($conexao, $sql); //A função mysqli_query($conexao, $sql) em PHP é usada para executar um comando SQL

    if (mysqli_affected_rows($conexao) > 0) { //verificando se teve alteração mno banco de dados
        $_SESSION['mensagem'] = 'Usuário criado com sucesso';
        header('location: index.php'); // após verificar ele envia a pessoa para index.php
        exit;
    } else {
        $_SESSION['mensagem'] = 'Usuário não foi criado '; // caso falhe
        header('location: index.php');
        exit;
    }




if (isset($_POST['update_usuario'])) {
    $usuario_id = mysqli_real_escape_string($conexao,$_POST['usuario_id']);



    $nome = mysqli_real_escape_string($conexao, trim($_POST['nome'])); //trim - serve para retirar o espaço da string
    $email = mysqli_real_escape_string($conexao, trim($_POST['email']));
    $data_nascimento = mysqli_real_escape_string($conexao, trim($_POST['data_nascimento']));
    $senha = mysqli_real_escape_string($conexao, trim($_POST['senha']));

    $sql = "UPDATE usuarios_d SET nome = '$nome', email = '$email', data_nascimento = '$data_nascimento'";

    if(!empty($senha)) {
        $sql .= ", senha=' " . password_hash($senha, PASSWORD_DEFAULT) . " ' ";
    }

    $sql .= "WHERE id = '$usuario_id'";

    mysqli_query($conexao, $sql); //A função mysqli_query($conexao, $sql) em PHP é usada para executar um comando SQL

    if (mysqli_affected_rows($conexao) > 0) { //verificando se teve alteração mno banco de dados
        $_SESSION['mensagem'] = 'Usuário atualizado com sucesso';
        header('location: index.php'); // após verificar ele envia a pessoa para index.php
        exit;
    } else {
        $_SESSION['mensagem'] = 'Usuário não foi atualizado '; // caso falhe
        header('location: index.php');
        exit;
    }

}}



if (isset($_POST['delete_usuario'])) {
    $usuario_id = mysqli_real_escape_string($conexao, $_POST['delete_usuario']);
    //echo $usuario_id;exit; mostra se está pegando o id do usuario 

    $sql = "DELETE FROM usuarios_d WHERE id = '$usuario_id'";

    mysqli_query($conexao,$sql);

    if (mysqli_affected_rows($conexao)> 0) {
        $_SESSION['mensagem'] = 'Usuário deletado com sucesso';
        header('location: index.php');
        exit;
    } else {
        $_SESSION['mensagem'] = 'Usuário não foi deletado';
        header('location: index.php');
        exit;
    } 

    }


?>