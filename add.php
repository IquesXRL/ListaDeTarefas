<?php 
    include_once("templates/header.php");

?>

<div class="boxForms container">

<p>Adicionar nova Tarefa</p>

<form action="<?= $baseurl?>config/process.php" method="post"> <!--Action indica onde deve processar os dados e o método do formulário-->
    <label>
        <input type="text" name="titulo" placeholder="Título da Tarefa:" required>
    </label>

    <label>
        <input type="date" name="data" placeholder="Prazo:" required>
    </label>

    <label>
        <textarea name="descricao" placeholder="Descrição da tarefa:" rows="10" cols="50" required></textarea>
    </label>

    <button type="submit" name="cadastrar">Cadastrar</button>

    
</form>
</div>


<?php  include_once("templates/footer.php") ?>