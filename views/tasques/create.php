<?php require "views/layouts/header.php"; ?>
<h1>Nova Tasca</h1>
<form action="/mvc/tasques" method="POST">
    <div class="mb-3">
        <label>Nom:</label>
        <input type="text" name="nom" class="form-control">
    </div>
    <button class="btn btn-success">Crear</button>
</form>
<?php require "views/layouts/footer.php"; ?>
