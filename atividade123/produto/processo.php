<?php
include "conexao.php";
$nome=$_POST["nome"];
$descricao=$_POST["descricao"];
$quantidade=$_POST["quantidade"];
$valor_de_vendas=$_POST["valor_de_vendas"];
$custo=$_POST["custo"];

$sql="INSERT INTO dados(nome,descricao,quantidade,valor_de_vendas,custo) VALUES ('$nome','$descricao','$quantidade','$valor_de_vendas','$custo')";

if($con->query($sql)===true){
	echo "<div style='display:flex;flex-direction:column;align-items:center;justify-content:center;height:80vh;font-family:Segoe UI,Arial,sans-serif;background:#f4f6fa;'>";
	echo "<img src='https://imgs.search.brave.com/JB6IqsiRhaLL7tGNn8N7JNDAACoi0tBfYK8DLoSPyvM/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly9tZWRp/YS50ZW5vci5jb20v/bERKZW5BUF9GOU1B/QUFBTS9idHMtdGh1/bWJzLXVwLWJ0cy1q/b2luaGEuZ2lm.gif' alt='Sucesso' style='width:120px;height:120px;margin-bottom:24px;'>";
	echo "<h2 style='color:#1976d2;margin-bottom:12px;'>Dados inseridos com sucesso!</h2>";
	echo "<a href='cliente.html' style='padding:10px 24px;background:#1976d2;color:#fff;border-radius:6px;text-decoration:none;font-weight:bold;box-shadow:0 2px 8px rgba(25,118,210,0.08);transition:background 0.2s;'>Voltar para fazer outro cadastro</a><br>";
	echo "<a href='../index.html' style='margin-top:12px;padding:10px 24px;background:#1976d2;color:#fff;border-radius:6px;text-decoration:none;font-weight:bold;box-shadow:0 2px 8px rgba(25,118,210,0.08);transition:background 0.2s;'>voltar para seleção de cadastro</a><br>";
	echo "</div>";
}else{
	echo "<div style='display:flex;flex-direction:column;align-items:center;justify-content:center;height:80vh;font-family:Segoe UI,Arial,sans-serif;background:#f4f6fa;'>";
	echo "<img src='https://imgs.search.brave.com/gzeYUfSJTHiHLLFqynMBwkTEmW3jG-r4YQ8Oyrx69mk/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly9tZWRp/YS50ZW5vci5jb20v/aHRndVV6SjdhLVlB/QUFBTS9lcnJvdS5n/aWY.gif' alt='Erro' style='width:120px;height:120px;margin-bottom:24px;'>";
	echo "<h2 style='color:#d32f2f;margin-bottom:12px;'>Erro ao inserir dados!</h2>";
	echo "<p style='color:#333;margin-bottom:18px;'>" . $con->error . "</p>";
	echo "<a href='cliente.html' style='padding:10px 24px;background:#d32f2f;color:#fff;border-radius:6px;text-decoration:none;font-weight:bold;box-shadow:0 2px 8px rgba(211,47,47,0.08);transition:background 0.2s;'>Voltar</a>";
	echo "</div>";
}
$con->close();
?>