<?PHP
include 'conexao.php';

$nome = $_POST['nome'];
$cpf = $_POST['cpf'];
$endereco = $_POST['endereco'];

$sql = "INSERT INTO cadastro (nome,cpf,endereco) values ('$nome','$cpf','$endereco')";

if ($con->query($sql)===true){

    echo 'cadastrado com sucesso <br>';
    echo "<a href = 'atividade2.html'>voltar</a>";

}else{

    echo 'error de conexao'.$con->error;
}

$con -> close();
?>