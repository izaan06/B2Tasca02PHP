<?php require "views/layouts/header.php"; ?>

<div class="text-center my-5">
    <div class="card shadow-sm mx-auto" style="max-width: 500px;">
        <div class="card-body">
            <div class="mb-3">
                <i class="bi bi-check2-square" style="font-size: 3rem; color: #0d6efd;"></i>
            </div>
            <h2 class="card-title">Mini MVC</h2>
            <p class="card-text text-muted">Gestor de Tasques amb PHP i Bootstrap</p>
            <a href="/mvc/tasques" class="btn btn-primary me-2">Veure Tasques</a>
            <a href="/mvc/tasques/create" class="btn btn-success">Nova Tasca</a>
        </div>
    </div>
</div>

<div class="row text-center mt-5">
    <div class="col-md-3 mb-3">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <i class="bi bi-eye" style="font-size: 2rem; color:#0d6efd;"></i>
                <h5 class="card-title mt-2">Visualitzar</h5>
                <p class="card-text">Consulta totes les tasques</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <i class="bi bi-plus-square" style="font-size: 2rem; color:#198754;"></i>
                <h5 class="card-title mt-2">Crear</h5>
                <p class="card-text">Afegeix noves tasques</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <i class="bi bi-pencil-square" style="font-size: 2rem; color:#ffc107;"></i>
                <h5 class="card-title mt-2">Editar</h5>
                <p class="card-text">Modifica tasques existents</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <i class="bi bi-trash" style="font-size: 2rem; color:#dc3545;"></i>
                <h5 class="card-title mt-2">Eliminar</h5>
                <p class="card-text">Esborra tasques</p>
            </div>
        </div>
    </div>
</div>

<?php require "views/layouts/footer.php"; ?>
