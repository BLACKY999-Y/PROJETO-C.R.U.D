<?php 
session_start();
require 'conexao.php'

?>


<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>USUÁRIO - EDITAR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    <?php include('navbar.php'); ?>

     <div class="container mt-5"> <!--container → Cria uma área centralizada e com margens laterais automáticas, onde o conteúdo do site fica alinhado e com espaçamento.
                                  mt-5 → Adiciona margem superior grande (margin-top: 5 → espaçamento acima do conteúdo).-->

                                  <!-- container → o espaço da página
                                       row →       uma linha dentro desse espaço
                                       col-* →     colunas dentro da linha-->

        <div class="row"> <!--row → Significa “linha”.
                          Dentro de um container Bootstrap, uma row organiza o conteúdo em colunas (col-*), formando um sistema de grade (grid).-->

          <div class="col-md-12"> <!--col-md-12 → Cria uma coluna que ocupa toda a largura (12 partes) da linha quando o tamanho da tela é médio (md) ou maior.
                                 (O Bootstrap divide a linha em 12 colunas — 12 é o total, 6 seria metade, 4 seria um terço, etc.)-->

            <div class="card"> <!--card → É um bloco visual com bordas, sombra e padding — usado para destacar conteúdo (como caixas de informações, formulários, posts, etc.).-->
                <div class="card-header">
                    <h4>Editar usuário
                        <a href="index.php" class="btn btn-danger float-end">Voltar</a>
                    </h4>
                </div>
                <div class="card-body">
                    <?php 
                    if (isset($_GET['id'])){
                        $usuario_id = mysqli_real_escape_string($conexao, $_GET['id']);
                        $sql = "SELECT * FROM usuarios_d WHERE id='$usuario_id'";
                        $query = mysqli_query($conexao,$sql);

                        if (mysqli_num_rows($query) > 0) {
                            $usuario = mysqli_fetch_array($query);
                        
                    
                    ?>



                    <form action="acoes.php" method="POST">
                        <input type="hidden" name="usuario_id" value="<?=$usuario['id']?>">
                        <div class="mb-3"> <!-- mb-3 = Isso cria um campo de formulário com espaçamento abaixo dele, para separar de outros elementos. 
                            m = margin (margem)
                            b = bottom (parte de baixo)
                            3 = tamanho da margem (em uma escala de 0 a 5, onde 0 é sem margem e 5 é o maior espaçamento)-->
                            <label>Nome</label>
                            <input type="text" name="nome" class="form-control" value="<?=$usuario['nome']?>">
                        </div>
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="text" name="email" class="form-control" value="<?=$usuario['email']?>"> 
                        </div>
                        
                        <div class="mb-3">
                            <label>Data de Nascimento</label>
                            <input type="date" name="data_nascimento" class="form-control" value="<?=$usuario['data_nascimento']?>">
                        </div>                        

                        <div class="mb-3">
                            <label>Senha</label>
                            <input type="password" name="senha" class="form-control">
                        </div>            

                        <div class="mb-3">
                            <button type="submit" name='update_usuario' class="btn btn-primary">Salvar</button>
                        </div>              
                    </form>
                    <?php 
                    } else {
                        echo '<h5> Usuário não encontrado </h5>' ;
                    }
                 }
                 ?>
                </div>
            </div>
          </div>
        </div>
     </div>
     
    

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>