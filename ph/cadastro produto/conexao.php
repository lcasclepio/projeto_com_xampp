<?php
$host = "localhost";
$usuario = "root";
$senha = "";
$banco = "produto";

$con = new mysqli($host, $usuario, $senha, $banco);

if($con->connect_error){

    die("error:".$con->connect_error);
}
?>