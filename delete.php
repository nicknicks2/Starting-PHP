<?php
include "conexao.php";
$id = 4;
$consulta = "delete from usuarios where id_usuario = '$id'";
$sql = mysqli+query ($connec,$consulta);
echo "Registro removido";



?>