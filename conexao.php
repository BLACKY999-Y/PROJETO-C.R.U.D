<?php 
define('HOST','localhost:3307'); //porta padrão é 3306 ,mas uso a 3307
define('USUARIO','root');
define('SENHA','');
define('DB','usuarios');

$conexao = mysqli_connect(HOST,USUARIO,SENHA,DB) or die('Não foi possível conectar');
?>