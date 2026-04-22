<?php
include '../includes/header.php';
require_once '../classes/Vehicle.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Cargar todos los vehículos para que el contador estático funcione
$listaVehiculos = Vehicle::getAll();
$contador = Vehicle::getContador();
?>

<div class="row">
    <div class="col-md-12">
        <h2 class="mb-4">Bienvenido al Panel de Gestión</h2>
    </div>
    
    <div class="col-md-4">
        <div class="card text-white bg-primary mb-3">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-car-front"></i> Vehículos Registrados</h5>
                <p class="card-text fs-2"><?php echo $contador; ?></p>
                <a href="vehicles.php" class="btn btn-light btn-sm">Ver Listado</a>
            </div>
        </div>
    </div>

    <?php if ($_SESSION['user_rol'] == 'administrador'): ?>
    <div class="col-md-4">
        <div class="card text-white bg-success mb-3">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-people"></i> Usuarios del Sistema</h5>
                <p class="card-text">Gestionar empleados y administradores.</p>
                <a href="users.php" class="btn btn-light btn-sm">Gestionar Usuarios</a>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <div class="col-md-4">
        <div class="card text-dark bg-warning mb-3">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-info-circle"></i> Información</h5>
                <p class="card-text small">Sesión iniciada como <strong><?php echo $_SESSION['user_rol']; ?></strong>.</p>
                <p class="card-text small">Fecha actual: <?php echo date('d/m/Y'); ?></p>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
