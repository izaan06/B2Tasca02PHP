<?php require "views/layouts/header.php"; ?>
<h1>Llistat de Tasques</h1>
<a href="/mvc/tasques/create" class="btn btn-primary mb-3">
    <i class="bi bi-plus-square"></i> Nova Tasca
</a><?php if (!empty($tasques)): ?>
<table class="table table-bordered">
    <tr class="table-primary">
        <th>ID</th>
        <th>Nom</th>
        <th>Accions</th>
    </tr>
    <?php foreach ($tasques as $t): ?>
    <tr>
        <td><?= $t['id'] ?></td>
        <td><?= htmlspecialchars($t['nom']) ?></td>
        <td>
            <a href="/mvc/tasques/<?= $t['id'] ?>/edit" class="btn btn-warning btn-sm">
                <i class="bi bi-pencil-square"></i> Editar
            </a>
            <form action="/mvc/tasques/<?= $t['id'] ?>/delete" method="POST" style="display:inline-block" onsubmit="return confirm('Segur que vols eliminar?');">
                <button class="btn btn-danger btn-sm">
                    <i class="bi bi-trash"></i> Eliminar
                </button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<?php else: ?>
<p>No hi ha tasques.</p>
<?php endif; ?>
<?php require "views/layouts/footer.php"; ?>
