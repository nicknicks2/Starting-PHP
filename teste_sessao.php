<?php 
    session_start();
    $_SESSION['nome'] = 'Fábio Venâncio';
    $_SESSION['email'] = 'fabio@gmail.com';
    $_SESSION['senha'] = 'fabio123';
    $_SESSION['nivel'] = '1';
    $_SESSION['status'] = true;

    echo "Sessão criada";

?>