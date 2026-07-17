<?php
include "connection.php";
$id = 1;
$texto_update = "Aula 1: Introdução ao PHP ORIENTADO A OBJETO" ;
$sql = $conn ->prepare("update aulas set titulo_aula = :titulo where id_aula = :id");
$sql->bindvalue(":id",$id);
$sql->bindvalue(":titulo",$texto_update);
$sql->execute();
echo "Registro atualizado sucesso!";
?>
