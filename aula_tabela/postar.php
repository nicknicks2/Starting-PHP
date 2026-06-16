<?php
//garantir a data e hora conforme o nosso fuso horário
date_default_timezone_set('America/Sao_Paulo');
 
include "conexao.php";
 
$titulo = $_POST['titulo'];
$paragrafo = $_POST['paragrafo'];
$data = date("Y-m-d"); //Y -> ano; m -> mês; d -> dia
//echo $data;
$sql = mysqli_query($conn,"INSERT INTO tb_postagens(titulo,texto,data_postagem) VALUES('$titulo','$paragrafo','$data')");
echo "<h1>Postagem publicada</h1>";
echo "<a href=visualizar.php>Visualizar postagens</a><br>";
echo "<a href=form_postagem.php>Nova postagem</a>";
?>