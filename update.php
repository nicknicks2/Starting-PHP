<?php
include "conexao.php";
$nome = "Felipe dos santos";
$email= "felipe.santos@gmail.com";
$senha = "felipe123456";

$sql = mysqli_query($connect, "update usuarios set nome = '$nome', email = '$email', senha = '$senha' where id_usuario = '2'");
echo "$nome foi atualizado";

?>