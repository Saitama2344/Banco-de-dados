<?php 
    require_once "db.php";
    function selecionarTabela($tabela){
    global $conexao;
    $sql = "SELECT * FROM $tabela";
    $resultado = mysqli_query
    ($conexao,$sql);
    return $resultado;
    }
?>