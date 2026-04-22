<?php
include "conexao.php";

$nome = $_POST["nome"];
$cpf = $_POST["cpf"];
$endereço = $_POST["endereço"];
$mensagem = $_POST["mensagem"];
$serie = $_POST["serie"];

$sql = "INSERT INTO cadastro(nome,cpf,endereço,mensagem,serie) VALUES ('$nome','$cpf','$endereço','$mensagem','$serie')";

if ($con->query($sql)===true){

    echo ("cadastro finalizado <br>");
    echo ("<a href='atividade3.html'>voltar</a>");
}else{

echo ("error".$con->error);
}

$con->close();
?>