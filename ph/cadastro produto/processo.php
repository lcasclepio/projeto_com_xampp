<?php
include "conexao.php";

$nome = $_POST["nome"];
$valor =$_POST["valor"];

$sql = "INSERT INTO dados (nome,valor) VALUES ('$nome','$valor')";

if ($con->query($sql) === TRUE) {

    echo ("cadastrado com sucesso");
    echo ("<a href= 'produto.html'>voltar</a><br>");
    echo ("<a href = 'index.html'>home</a><br>");

} else {

    die("erro:".$con->error);
}
?>