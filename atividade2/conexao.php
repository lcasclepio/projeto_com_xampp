<?php
$host = "localhost";
$usuario = "root";
$senha = "";
$banco = "atividade2";

$con = new mysqli ($host,$usuario,$senha,$banco);

if($con -> connect_error){

    die ("erro de conexao".$con -> connect_error);
}
?>