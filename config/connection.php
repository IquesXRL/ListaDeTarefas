<?php

$host = "localhost";
$dbname = "listadetarefas";
$user = "root";
$pass = "";

    try {

        $conn = new PDO("mysql:host=$host; dbname=$dbname", $user, $pass);

        //"PDO lide com os Erros"
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    } catch(PDOException $e){
        $error = $e->getMessage();
        echo "Erro: $error";
    };