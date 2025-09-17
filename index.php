<?php
echo '<pre>';
print_r($_GET);
print_r($_POST);
echo '</pre>';

    $nossaVariavel = 'Teste de digitação';
    $outraVariavel = 'mas um teste de digitacao';

    $numero = '07';
    $numeroInt = 3;
    $numeroFloat = 3.50;
    $numeroBool = false; 

    ?>
    <h2>
        <?= $numero = $numero ?>
        <p>Teste extenso</p>
    </h2>

    // variaveis globais
    // - informaçoes pertinentes à requisição feita 
    // - informações do servidor que vai processar
    // - informações do ambiente  
   
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h3>Formulário de exemplo</h3>
    <form> action="index.php" method="GET">
        <label for="login">login:</label>
        <input type="text" name="login">>
        <br>
        <label for="password">senha:</label>
        <input type="password" name="senha">
        <br>
        <button type="submit">Acessar</button>
    </form>
</html>