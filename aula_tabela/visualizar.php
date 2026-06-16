<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tela de visualização</title>
    <style>
        #pesquisar{
            width: 80%;
            height: 10px 30px;
        }

        #bt_pesquisa{
            padding: 10px 30px;
        }

        div{
            border: 1px solid black;
            width: 96%;
            height: 20px;
            margin: 20px 0;
        }

        h1,p,span{
            color: #333;
            font-size: 20px
        }
    </style>
</head>
<body>
    <form action="visualizar.php" method="post">
        <input type="text" name="pesquisa" id="pesquisa">
        <input type="submit" value="Pesquisar">
    </form>

    <?php
    include "conexao.php";
    $sql = mysqli_query($conn,"select * from tb_postagens");
    while($linha = mysqli_fetch_array($sql)){
        echo "<div>";
        echo "<h1>$linha[titulo]</h1>";
        echo "<p>$linha[texto]</p>";
        echo "<span>$linha[data_postagem]</span>";
        echo "</div>";
    }
    ?>
</body>
</html>