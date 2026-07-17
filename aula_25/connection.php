<?php
$host = "VPR0719087W11-1\SQLEXPRESS";
$user = "sa";
$pass = "123456";
$banco = "bancophp";
 
try{
    $conn = new PDO("sqlsrv:server=$host;Database=$banco",$user,$pass);
    echo "Conexão Ok";
}
catch(PDOException $e){
    echo $e->getMessage();
}
 
?>