<?php 
  include "acoes.php";
  $usuarios = selecionarTabela("usuarios")
  
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Lista de usuarios</h1>
    <hr>
    <ul>
         <?php  if(mysqli_num_rows ($usuarios) >0): ?>
            <?php foreach ($usuarios as $usuario) :?>
                <!--conteudo do foreach-->
                <li><?php  echo $usuarios ['nome']?></li>
                <?php  endforeach?>
          <?php else: ?>
            <?php ?>
            <li>Nenhum usuario encontrado</li>
            <?php endif ?>
    </ul>
</body>
</html>