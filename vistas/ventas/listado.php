<main class="app-main">

    <div class="app-content-header">
        <div class="container-fluid">
            <h1 class="mb-0 fs-3">Ventas</h1>
        </div>
    </div>

    <div class="container-fluid">

        <table class="table table-bordered table-striped">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Fecha</th>
                    <th>Valor Total</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($ventas as $venta): ?>

                    <tr>
                        <td><?= $venta->id ?></td>

                        <td>
                            <?= htmlspecialchars($venta->fecha) ?>
                        </td>
                        <td>
                            <?= htmlspecialchars($venta->valor_total) ?>
                        </td>

                        <td>
                            <a href="?c=venta&a=formulario&id=<?= $venta->id ?>"
                               class="btn btn-primary">
                                Editar
                            </a>

                            <a href="?c=venta&a=borrar&id=<?= $ventaa->id ?>"
                               class="btn btn-danger"
                               >
                                Eliminar
                            </a>
                        </td>
                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

        <a href="?c=venta&a=formulario"
           class="btn btn-success">
            Agregar Venta
        </a>

    </div>

</main>
