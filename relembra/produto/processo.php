<?php
include  "conexao.php";


$nome=$_POST["nome"];

$sql = "INSERT INTO produto(nome) VALUES ('$nome')";

if ($conn->query($sql) === TRUE) {
    
    echo "cadastro realizado com sucesso";
    echo("<a href='produto.html'>novo cadastro</a><br>");
    echo ("<a href='../index.html'>Menu principal</a>");

} else {
    die("erro ao cadastrar: ". $conn->error);
}
$conn->close();
?>