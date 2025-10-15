<?php 
    if(isset($_SESSION['mensagem'])):
?>

<div class="alert alert-warning alert-dismissible fade show" role="alert">
    <?= $_SESSION['mensagem']; //É UM ECHO PARA MOSTRAR A MENSAGEM ?> 
    <button type='button' class="btn-close" data-bs-dismiss='alert' aria-label='close'></button>
</div>

<?php 
   unset($_SESSION['mensagem']);
   endif;
?>

<!--Classe	                        Função
alert	----------------    Define que é um alerta
alert-warning-----------	Define a cor (amarelo/aviso). Pode ser alert-success, alert-danger, etc.
alert-dismissible ------	Permite que o alerta possa ser fechado
fade show --------------	Animação de aparecer/desaparecer
btn-close --------------	Botão de fechar (um "x") no canto do alerta
unset($_SESSION['mensagem']); ---------  Apaga a mensagem depois de mostrar
-->