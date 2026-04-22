<?php
include "conexao.php";

$nome = $_POST["nome"];
$sobrenome = $_POST["sobrenome"];
$sexo = $_POST["sexo"];
$cpf = $_POST["cpf"];
$telefone = $_POST["telefone"];
$endereco = $_POST["endereco"];
$email = $_POST["email"];
$cep = $_POST["cep"];
$situacao = $_POST["situacao"];
$mensagem = $_POST["mensagem"];

$sql = "INSERT INTO dados (nome, sobrenome, sexo, cpf, telefone, endereco, email, cep, situacao, mensagem) 
        VALUES ('$nome', '$sobrenome', '$sexo', '$cpf', '$telefone', '$endereco','$email', '$cep', '$situacao', '$mensagem')";

if ($conn->query($sql) === TRUE) {
    echo "<div style='display:flex;flex-direction:column;align-items:center;justify-content:center;height:80vh;font-family:Segoe UI,Arial,sans-serif;background:#f4f6fa;'>";
    echo "<img src='https://i.makeagif.com/media/6-05-2017/Jr9Cww.gif' alt='Sucesso' style='width:160px;height:160px;margin-bottom:24px;border-radius:12px;'>";
    echo "<h2 style='color:#1976d2;margin-bottom:12px;'>Cliente cadastrado com sucesso!</h2>";
    echo "<a href='cadastro.html' style='padding:10px 24px;background:#1976d2;color:#fff;border-radius:6px;text-decoration:none;font-weight:bold;box-shadow:0 2px 8px rgba(25,118,210,0.08);transition:background 0.2s;'>voltar para fazer outro cadastro</a><br>";
    echo "<a href='../index.html' style='margin-top:12px;padding:10px 24px;background:#1976d2;color:#fff;border-radius:6px;text-decoration:none;font-weight:bold;box-shadow:0 2px 8px rgba(25,118,210,0.08);transition:background 0.2s;'>voltar para seleção de cadastro</a><br>";
    echo "</div>";
} else {
    echo "<div style='display:flex;flex-direction:column;align-items:center;justify-content:center;height:80vh;font-family:Segoe UI,Arial,sans-serif;background:#f4f6fa;'>";
    echo "<img src='https://i.pinimg.com/originals/bd/13/b0/bd13b0bf65cc03b3567fa402c815394f.gif' alt='Erro' style='width:160px;height:160px;margin-bottom:24px;border-radius:12px;'>";
    echo "<h2 style='color:#d32f2f;margin-bottom:12px;'>Erro ao cadastrar!</h2>";
    echo "<p style='color:#333;margin-bottom:18px;'>" . $conn->error . "</p>";
    echo "<a href='cadastro.html' style='padding:10px 24px;background:#d32f2f;color:#fff;border-radius:6px;text-decoration:none;font-weight:bold;box-shadow:0 2px 8px rgba(211,47,47,0.08);transition:background 0.2s;'>Voltar</a>";
    echo "</div>";
}

$conn->close();
?>
