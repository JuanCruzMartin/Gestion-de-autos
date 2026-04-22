<?php
include '../includes/header.php';
require_once '../classes/Vehicle.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$message = '';

// Procesar Alta
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add') {
    $v = new Vehicle($_POST['marca'], $_POST['modelo'], $_POST['anio'], $_POST['precio']);
    if ($v->save()) {
        $message = '<div class="alert alert-success">Vehículo agregado con éxito.</div>';
    } else {
        $message = '<div class="alert alert-danger">Error al agregar vehículo.</div>';
    }
}

// Procesar Actualización
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'update') {
    if (Vehicle::update($_POST['id'], $_POST['marca'], $_POST['modelo'], $_POST['anio'], $_POST['precio'])) {
        $message = '<div class="alert alert-success">Vehículo actualizado con éxito.</div>';
    } else {
        $message = '<div class="alert alert-danger">Error al actualizar vehículo.</div>';
    }
}

// Procesar Baja
if (isset($_GET['delete'])) {
    if (Vehicle::delete($_GET['delete'])) {
        $message = '<div class="alert alert-warning">Vehículo eliminado.</div>';
    }
}

$listaVehiculos = Vehicle::getAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-car-front-fill"></i> Gestión de Vehículos</h2>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addVehicleModal">
        <i class="bi bi-plus-lg"></i> Nuevo Vehículo
    </button>
</div>

<?php echo $message; ?>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Marca</th>
                    <th>Modelo</th>
                    <th>Año</th>
                    <th>Precio</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($listaVehiculos as $v): ?>
                <tr>
                    <td><?php echo $v->getId(); ?></td>
                    <td><?php echo $v->getMarca(); ?></td>
                    <td><?php echo $v->getModelo(); ?></td>
                    <td><?php echo $v->getAnio(); ?></td>
                    <td>$<?php echo number_format($v->getPrecio(), 2); ?></td>
                    <td>
                        <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editVehicleModal<?php echo $v->getId(); ?>"><i class="bi bi-pencil"></i></button>
                        <a href="?delete=<?php echo $v->getId(); ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro que desea eliminar?')"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>

                <!-- Modal Editar -->
                <div class="modal fade" id="editVehicleModal<?php echo $v->getId(); ?>" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Editar Vehículo</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <form method="POST">
                                <input type="hidden" name="action" value="update">
                                <input type="hidden" name="id" value="<?php echo $v->getId(); ?>">
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label">Marca</label>
                                        <input type="text" name="marca" class="form-control" value="<?php echo $v->getMarca(); ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Modelo</label>
                                        <input type="text" name="modelo" class="form-control" value="<?php echo $v->getModelo(); ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Año</label>
                                        <input type="number" name="anio" class="form-control" value="<?php echo $v->getAnio(); ?>" required min="1900" max="2027">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Precio</label>
                                        <input type="number" step="0.01" name="precio" class="form-control" value="<?php echo $v->getPrecio(); ?>" required>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                    <button type="submit" class="btn btn-warning">Actualizar</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php if (empty($listaVehiculos)): ?>
                <tr>
                    <td colspan="6" class="text-center">No hay vehículos registrados.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Alta -->
<div class="modal fade" id="addVehicleModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Agregar Nuevo Vehículo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <input type="hidden" name="action" value="add">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Marca</label>
                        <input type="text" name="marca" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Modelo</label>
                        <input type="text" name="modelo" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Año</label>
                        <input type="number" name="anio" class="form-control" required min="1900" max="2027">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Precio</label>
                        <input type="number" step="0.01" name="precio" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
