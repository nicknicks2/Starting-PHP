<?php
include "connection.php";
$id = 7;
$sql = $conn ->prepare("delete from aulas where id_aula = :id");
$sql->bindvalue(":id",$id);
$sql->execute();
echo "Registro removido com sucesso!";
?>