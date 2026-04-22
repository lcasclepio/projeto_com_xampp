<?php
include "conexao.php";

$nome =$_POST["nome"];
$cpf =$_POST["cpf"];

$sql = "INSERT INTO dados (nome,cpf) VALUES ('$nome','$cpf')";


if($con->query($sql)===TRUE){

    echo("cadastrado com sucesso<br>");
    echo("<img src='https://imgs.search.brave.com/Ml11HQ7BrUmv36ask2WDTRwO8RjgXqZipmqaJJKeW9g/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly9tZWRp/YS50ZW5vci5jb20v/VWN6ZjQ3WE43ZVVB/QUFBTS9jbGFwcGlu/Zy1oYW5kcy5naWY.gif'><br>");
    echo("<a href='pessoa.html'>voltar</a><br>");
    echo("<a href='index.html'>home</a><br>");

}else{
    echo("erro ao cadastrar".$con->error);
}
?>