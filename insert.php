<?php
include "conexao.php";
$nome_usuario = "Fefe";
$email_usuario = "fefe@gmail.com";
$senha_usuario = "fefe123";

//insert || update || select || delect
$sql = mysqli_query($connect, "insert into usuarios(nome,email,senha) value('$nome_usuario', '$email_usuario', '$senha_usuario')");
echo "Cadastro efetuado com sucesso";

?>