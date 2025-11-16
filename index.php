<?php
    include_once("templates/header.php");
    include_once("config/process.php");
    
?>

<div class="container corpo-lista">
    <h1>Lista de Tarefas</h1>

    <!--Lista de Tarefas-->
    <table>
        <thead>
            <tr class="head-table">
                <th>ID</th>
                <th>Titulo</th>
                <th>Data</th>
                <th></th>
            </tr>
        </thead>

        <tbody>
        <!--Foreatch php-->
        <?php foreach($dataTarefas as $dataTarefa): ?>
            <tr>
                <td><?= $dataTarefa['id'] ?></td>
                <th class="nome-tabela-tarefa"><?= $dataTarefa['titulo']?></th>
                <td><?= $dataTarefa['prazo']?></td>
                <td>
                    <a href="<?= $baseurl?>show.php?id=<?=$dataTarefa['id']?>">Show</a>
                    <a href="<?= $baseurl?>edit.php?id=<?=$dataTarefa['id']?>">Edit</a>
                     <form action="<?= $baseurl?>/config/process.php" method="POST" style="display:inline;">
                        <input type="hidden" name="type" value="delete">
                        <input type="hidden" name="id" value="<?= $dataTarefa['id'] ?>">
                        <button type="submit">Excluir</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>


<?php
    include_once("templates/footer.php")
?>