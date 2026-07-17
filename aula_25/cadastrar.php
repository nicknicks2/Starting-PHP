<?php
include "connection.php";
$titulo = $_POST['titulo'];
$descricao = $_POST['descricao'];
//1-pendente; 2- em andamento; 3- concluido
$status = 1;

$sql = $conn ->prepare("INSERT INTO tarefas(titulo,descricao,status_tarefa)values(:t,:d,:s)");
$sql->bindvalue(":t",$titulo);
$sql->bindvalue(":d",$descricao);
$sql->bindvalue(":s",$status);
$sql->execute();
echo "Tarefa cadastrada com sucesso!";
echo "<a href=form_cad_tarefa.html>[+]Outra tarefa</a><br>";
?>