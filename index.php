<?php include("includes/header.php"); ?>

<div class="container mt-5">
    <h1 class="text-center mb-4">Sistema de Obstetricia - Seguimiento</h1>
    <p class="text-center">Seleccione un módulo para gestionar</p>

    <div class="row">
        <div class="col-md-4 mb-3">
            <a href="pacientes.php" class="btn btn-primary w-100">👩 Pacientes</a>
        </div>
        <div class="col-md-4 mb-3">
            <a href="obstetras.php" class="btn btn-success w-100">🧑‍⚕️ Obstetras</a>
        </div>
        <div class="col-md-4 mb-3">
            <a href="controles.php" class="btn btn-warning w-100">📅 Controles Médicos</a>
        </div>
        <div class="col-md-4 mb-3">
            <a href="consultas.php" class="btn btn-info w-100">📋 Consultas</a>
        </div>
        <div class="col-md-4 mb-3">
            <a href="derivaciones.php" class="btn btn-secondary w-100">📤 Derivaciones</a>
        </div>
        <div class="col-md-4 mb-3">
            <a href="reportes.php" class="btn btn-dark w-100">📊 Reportes</a>
        </div>
    </div>
</div>

<?php include("includes/footer.php"); ?>
