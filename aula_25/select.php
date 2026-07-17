<?php
include "connection.php";
$id = 1;
$sql = $conn->prepare("select * from aulas where id_aula = :id");
$sql->bindValue(":id",$id);
$sql->execute();
 
//pegar o resultado da consulta pelo nome  das colunas
$resultado = $sql->fetch(PDO::FETCH_ASSOC);
 
//var_dump($resultado);
echo "Id da aula: ".$resultado['id_aula']."<br>";
echo "Titulo da aula: ".$resultado['titulo_aula']."<br>"
 
 
?>