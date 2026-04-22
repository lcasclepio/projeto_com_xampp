<?php
$host = "localhost";
$usuario = "root";
$senha = "";
$banco = "atividade";

$con = new mysqli($host,$usuario,$senha,$banco);

if($con -> connect_error){

    die ("erro de conexao".$con -> connect_error);
}
?>