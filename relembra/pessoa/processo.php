<?php
include "conexao.php";

$nome = $_POST["nome"];
$mensagem = $_POST["mensagem"];


$sql = "INSERT INTO pessoa(nome, mensagem) VALUES ('$nome','$mensagem')";


if ($conn->query($sql)===TRUE){
    echo ("cadastrado com sucesso");
    echo ("<a href='pessoa.html'>voltar</a>");
    echo ("<a href='../index.html'>Menu principal</a>");
}else{
    echo ("erro ao cadastrar: " . $conn->error);
}

?>