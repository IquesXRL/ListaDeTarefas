<?php 
//importações
    include_once('config/process.php');
    include_once('config/url.php');

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="<?=$baseurl?>/css/style.css">
</head>
<body>

    <header class="container">
        <nav class="container">
            <a>
                <img class="logo" src="<?= $baseurl?>img/icone-listadetarefas.png">
            </a>
            <div class="lista-menu container">
                <a class="item-menu" href="<?= $baseurl?>">Ver lista</a>
                <a class="item-menu" href="<?= $baseurl?>/add.php">Adicionar tarefa</a>
            </div>
        </nav>
        </ul>
    </header>

