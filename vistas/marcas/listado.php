<main class="app-main">

    <div class="app-content-header">
        <div class="container-fluid">
            <h1 class="mb-0 fs-3">Listado de Marcas</h1>
        </div>
    </div>

    <div class="container-fluid">

        <table class="table table-bordered table-striped">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Descripción</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($marcas as $marca): ?>

                    <tr>
                        <td><?= $marca->id ?></td>

                        <td>
                            <?= htmlspecialchars($marca->nombre) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($marca->descripcion) ?>
                        </td>

                        <td>
                            <a href="?c=marca&a=formulario&id=<?= $marca->id ?>"
                               class="btn btn-primary">
                                Editar
                            </a>

                            <a href="?c=marca&a=borrar&id=<?= $marca->id ?>"
                               class="btn btn-danger"
                               onclick="return confirm('¿Deseas eliminar esta marca?')">
                                Eliminar
                            </a>
                        </td>
                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

        <a href="?c=marca&a=formulario"
           class="btn btn-success">
            Agregar Marca
        </a>

    </div>

</main>
