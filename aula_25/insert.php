<?php
include "connection.php";
$titulo_aula = "Criação de conexão usando a classe PDO";
$sql = $conn ->prepare("insert into aulas(titulo_aula)values(:aula)");
$sql->bindvalue(":aula",$titulo_aula);
$sql->execute();
echo "insert realizado com sucesso!";
?>