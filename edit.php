<?php include_once("templates/header.php"); ?>

<div class="container boxForms">

    <p>Atualizar dados</p>

<form action="<?= $baseurl ?>/config/process.php" method="POST">
  <input type="hidden" name="type" value="edit">
  <input type="hidden" name="id" value="<?= $dataTarefa['id'] ?>">

  <label>
    <input type="text" name="titulo" value="<?= $dataTarefa['titulo'] ?>" required>
  </label>

  <label>
    <input type="date" name="data" value="<?= $dataTarefa['prazo'] ?>" required>
  </label>

  <label>
    <textarea name="descricao" rows="10" cols="50" required><?= $dataTarefa['tarefa'] ?></textarea>
  </label>

  <button type="submit">Atualizar</button>
</form>


</div>

<?php include_once("templates/footer.php"); ?>