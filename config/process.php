<?php

include_once('connection.php');


//Exibe os dados da lista na tabela
    $query = "SELECT * FROM tarefas";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $dataTarefas = $stmt->fetchAll(PDO::FETCH_ASSOC);

//Adiciona Tarefas no banco - add.php
    //Receber dados do formulário
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cadastrar'])) {
        $titulo = $_POST['titulo'];
        $data = $_POST['data'];
        $descricao = $_POST['descricao'];

         //Prepared Statement/SQL
    try {
            $sql = "INSERT INTO tarefas (titulo, prazo, tarefa) VALUE(:titulo, :prazo, :tarefa)";

    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':titulo', $titulo);
    $stmt->bindParam(':prazo', $data);
    $stmt->bindParam(':tarefa', $descricao);

    $stmt->execute();
    //echo "Tarefa adicionada!";

    header("Location:".$baseurl."../index.php");

    } catch (PDOException $e){
        echo "erro no cadastro:".$e->getMessage();
    }

        // Aqui você pode validar e inserir no banco
} else {
    //echo "Formulário não enviado!";
}


//Read - Le os dados pelo ID - show.php
    if(isset($_GET['id'])){ //"Se a variável por diferente de Null"
        $id = $_GET['id']; //$id = id passado na url personalizada da ação

            // Busca a tarefa pelo ID
    $sql = "SELECT * FROM tarefas WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(":id", $id);
    $stmt->execute();

    $dataTarefa = $stmt->fetch(PDO::FETCH_ASSOC);
    };


    //Update - Atualiza os dados
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['type']) && $_POST['type'] === 'edit') {

    $id = $_POST['id'];
    $titulo = $_POST['titulo'];
    $data = $_POST['data'];
    $descricao = $_POST['descricao'];

    try {
        $sql = "UPDATE tarefas 
                SET titulo = :titulo, prazo = :prazo, tarefa = :tarefa 
                WHERE id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':titulo', $titulo);
        $stmt->bindParam(':prazo', $data);
        $stmt->bindParam(':tarefa', $descricao);

        $stmt->execute();

        header("Location: " . $baseurl . "../index.php?update=success");
        exit;
    } catch(PDOException $e) {
        echo "Erro -> " . $e->getMessage();
    }
};

// Delete - Excluir tarefa
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['type']) && $_POST['type'] === 'delete') {
    $id = $_POST['id'];

    $sql = "DELETE FROM tarefas WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(":id", $id);

    try {
        $stmt->execute();
        $_SESSION["msg"] = "Tarefa excluída com sucesso!";
    } catch(PDOException $e) {
        $_SESSION["msg"] = "Erro ao excluir: " . $e->getMessage();
    }

    header("Location: " . $baseurl . "../index.php?update=success");
    exit;
}

    