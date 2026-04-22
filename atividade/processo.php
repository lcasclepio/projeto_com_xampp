<?php
include "conexao.php";
$nome = $_POST ["nome"];
$serie = $_POST ["serie"];

$sql = "INSERT INTO tarefa (nome,serie) VALUES ('$nome','$serie')";

if($con->query($sql)===true){

echo("cadastrado com sucesso");
echo("<a href='atividade.html'>voltar</a>");

}else{

    die("error".$con->error);

}

$con->close();

?>