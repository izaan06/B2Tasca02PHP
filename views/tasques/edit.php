<?php require "views/layouts/header.php"; ?>

<h1>Editar Tasca</h1>

<form action="/mvc/tasques/<?= $tasca['id'] ?>" method="POST">
    <div class="mb-3">
        <label for="nom" class="form-label">Nom de la Tasca:</label>
        <input type="text" name="nom" id="nom" class="form-control" value="<?= htmlspecialchars($tasca['nom']) ?>" required>
    </div>
    <button type="submit" class="btn btn-warning">
        <i class="bi bi-pencil-square"></i> Guardar
    </button>
    <a href="/mvc/tasques" class="btn btn-secondary">Cancel·lar</a>
</form>

<?php require "views/layouts/footer.php"; ?>
