<?php
include "conexao.php";
$nome = $_POST['nome'];
$email = $_POST['email'];
$senha = $_POST['senha'];
$confirmar = $_POST['confirmar'];

if($senha == $confirmar){
    $sql = mysqli_query($conn, "insert into tb_usuarios (nome, email, senha) VALUES 
                            ('$nome', '$email', '$senha')");
    echo "Cadastro realizado com sucesso!<br>";
    echo "<a href='form_cadastro.php'>Cadastrar outro usuário</a>";
}else{
    echo "<a href='form_cadastro.php'>As senhas não coincidem, voltar para corrigir</a>";
}

?>