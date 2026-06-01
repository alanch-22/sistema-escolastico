<?php

// Se importa el modelo Nota.
// Este modelo permite listar, registrar, editar y eliminar notas.
require_once '../../model/Notas.php';

// Se importa el modelo Alumno.
// Este modelo permite obtener alumnos para mostrarlos en el select.
require_once '../../model/Alumno.php';


// Se crea un objeto del modelo Nota.
$nota = new Notas();

// Se crea un objeto del modelo Alumno.
$alumno = new Alumno();


// Arreglo con valores vacíos.
// Sirve para que el formulario funcione al registrar y al editar.
$data = [
    'id_nota' => '',
    'materia' => '',
    'nota1' => '',
    'nota2' => '',
    'nota3' => '',
    'npromedio' => '',
    'id_alumno' => ''
];


// Si existe un ID en la URL, significa que se está editando una nota.
// Ejemplo: formulario.php?id=2
if (isset($_GET['id'])) {

    // Se obtiene la nota por ID.
    // Si no encuentra datos, mantiene el arreglo vacío.
    $data = $nota->obtenerPorId($_GET['id']) ?? $data;
}


// Se obtienen todas las notas registradas para mostrarlas en la tabla.
$notas = $nota->obtenerTodos();


// Se obtienen todos los alumnos registrados.
// Esto sirve para llenar el select de alumnos.
$alumnos = $alumno->obtenerTodos();

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Notas</title>

    <!-- Bootstrap CSS para diseño visual -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons para íconos -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
  background-color: #0b0b0b; /* mismo negro elegante */
  font-family: 'Segoe UI', sans-serif;
  padding: 3rem 1rem;
}

.card-custom {
  background-color: #e4ded3; /* crema elegante */
  border-radius: 18px;
  box-shadow: 0 15px 35px rgba(0,0,0,0.5);
  padding: 2rem;
  margin-bottom: 2rem;
  border: 1px solid rgba(255,255,255,0.1);
}

.title {
  text-align: center;
  margin-bottom: 2rem;
  font-weight: 700;
  color: #111;
}

/* Inputs iguales */
.form-control, .form-select {
  height: 46px;
  border-radius: 0.375rem;
  padding-left: 2.5rem;
}

/* Botón principal */
.btn-save {
  background-color: #1a1a1a;
  color: #f5f0e6;
  border: none;
  font-weight: 600;
  padding: 0.75rem;
  width: 100%;
  border-radius: 10px;
  transition: 0.3s;
}

.btn-save:hover {
  background-color: #b89b6a;
  color: #111;
}

/* Botón limpiar */
.btn-clear {
  width: 100%;
  font-weight: 500;
  border-radius: 0.375rem;
  padding: 0.75rem;
}

/* Tabla igual */
.table thead th {
  background-color: #0b0b0b;
  color: white;
  font-weight: 500;
  border: none;
}

.table td, .table th {
  vertical-align: middle;
}

/* Badges (puedes adaptar a notas) */
.badge-aprobado {
  background-color: #198754;
  color: white;
  padding: 0.35rem 0.65rem;
  border-radius: 0.375rem;
  font-size: 0.85rem;
}

.badge-reprobado {
  background-color: #dc3545;
  color: white;
  padding: 0.35rem 0.65rem;
  border-radius: 0.375rem;
  font-size: 0.85rem;
}

/* Iconos en inputs */
.form-group {
  position: relative;
  margin-bottom: 1.5rem;
}

.form-group i {
  position: absolute;
  top: 50%;
  left: 0.75rem;
  transform: translateY(-50%);
  color: #6c757d;
}
    </style>
</head>

<body>

<div class="main-container">

    <!-- Enlace para volver al dashboard -->
    <a href="../dashboard/dashboard.php" class="back-link">
        <i class="bi bi-arrow-left-circle"></i> Volver al dashboard
    </a>

    <!-- TARJETA DEL FORMULARIO -->
    <div class="card-custom">

        <!-- Título dinámico: cambia si se está editando o registrando -->
        <h4 class="title">
            <i class="bi bi-journal-check"></i>
            <?= isset($_GET['id']) ? 'Editar Nota' : 'Registro de Nota' ?>
        </h4>

        <!-- Formulario que enviará los datos al controlador de notas -->
        <form action="../../controller/NotasController.php" method="POST" onsubmit="calcularPromedio()">

            <!-- Si se está editando, se envía el id_nota oculto -->
            <?php if (isset($_GET['id'])): ?>
                <input type="hidden" name="id_nota" value="<?= htmlspecialchars($data['id_nota']) ?>">
                <input type="hidden" name="accion" value="editar">
            <?php endif; ?>

            <div class="row">

                <!-- SELECT DE ALUMNO -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Alumno</label>

                    <select name="id_alumno" class="form-select" required>
                        <option value="">Seleccione un alumno</option>

                        <!-- Se recorren todos los alumnos para llenar el select -->
                        <?php foreach ($alumnos as $a): ?>
                            <option 
                                value="<?= htmlspecialchars($a['id_alumno']) ?>"
                                <?= $data['id_alumno'] == $a['id_alumno'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($a['nombres'] . ' ' . $a['apellidos']) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <!-- CAMPO MATERIA -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Materia</label>

                    <input 
                        type="text" 
                        name="materia" 
                        class="form-control" 
                        placeholder="Ejemplo: Programación Web"
                        value="<?= htmlspecialchars($data['materia']) ?>"
                        required>
                </div>

                <!-- CAMPO NOTA 1 -->
                <div class="col-md-3 mb-3">
                    <label class="form-label">Nota 1</label>

                    <input 
                        type="number" 
                        step="0.01" 
                        min="0" 
                        max="100"
                        name="nota1"
                        id="nota1"
                        class="form-control"
                        value="<?= htmlspecialchars($data['nota1']) ?>"
                        oninput="calcularPromedio()"
                        required>
                </div>

                <!-- CAMPO NOTA 2 -->
                <div class="col-md-3 mb-3">
                    <label class="form-label">Nota 2</label>

                    <input 
                        type="number" 
                        step="0.01" 
                        min="0" 
                        max="100"
                        name="nota2"
                        id="nota2"
                        class="form-control"
                        value="<?= htmlspecialchars($data['nota2']) ?>"
                        oninput="calcularPromedio()"
                        required>
                </div>

                <!-- CAMPO NOTA 3 -->
                <div class="col-md-3 mb-3">
                    <label class="form-label">Nota 3</label>

                    <input 
                        type="number" 
                        step="0.01" 
                        min="0" 
                        max="100"
                        name="nota3"
                        id="nota3"
                        class="form-control"
                        value="<?= htmlspecialchars($data['nota3']) ?>"
                        oninput="calcularPromedio()"
                        required>
                </div>

                <!-- CAMPO PROMEDIO -->
                <div class="col-md-3 mb-3">
                    <label class="form-label">Promedio</label>

                    <!-- Este campo sí tiene name="promedio".
                         Eso es importante porque PHP necesita recibirlo por POST. -->
                    <input 
                        type="text" 
                        name="npromedio"
                        id="npromedio"
                        class="form-control promedio-box"
                        value="<?= htmlspecialchars($data['npromedio']) ?>"
                        readonly>
                </div>

            </div>

            <div class="d-flex gap-2 mt-2">

                <!-- Botón guardar o actualizar -->
                <button type="submit" class="btn-save">
                    <i class="bi bi-save me-2"></i>
                    <?= isset($_GET['id']) ? 'Actualizar Nota' : 'Guardar Nota' ?>
                </button>

                <!-- Botón limpiar -->
                <a href="formulario.php" class="btn btn-outline-secondary w-100">
                    <i class="bi bi-x-circle me-2"></i>
                    Limpiar
                </a>

            </div>

        </form>
    </div>

    <!-- TARJETA DE LA TABLA -->
    <div class="card-custom">

        <h4 class="title">
            <i class="bi bi-table"></i>
            Lista de Notas
        </h4>

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Alumno</th>
                        <th>Materia</th>
                        <th>Nota 1</th>
                        <th>Nota 2</th>
                        <th>Nota 3</th>
                        <th>Promedio</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>

                <tbody>

                    <!-- Se recorren todas las notas registradas -->
                    <?php foreach ($notas as $n): ?>

                        <tr>
                            <td><?= htmlspecialchars($n['id_nota']) ?></td>

                            <td>
                                <?= htmlspecialchars($n['nombres'] . ' ' . $n['apellidos']) ?>
                            </td>

                            <td><?= htmlspecialchars($n['materia']) ?></td>
                            <td><?= htmlspecialchars($n['nota1']) ?></td>
                            <td><?= htmlspecialchars($n['nota2']) ?></td>
                            <td><?= htmlspecialchars($n['nota3']) ?></td>

                            <td>
                                <strong><?= number_format($n['npromedio'], 2) ?></strong>
                            </td>

                            <td class="text-center">

                                <!-- Botón editar -->
                                <a 
                                    href="formulario.php?id=<?= htmlspecialchars($n['id_nota']) ?>" 
                                    class="action-btn edit-btn"
                                    title="Editar">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <!-- Botón eliminar -->
                                <a 
                                    href="../../controller/NotasController.php?eliminar=<?= htmlspecialchars($n['id_nota']) ?>" 
                                    class="action-btn delete-btn"
                                    title="Eliminar"
                                    onclick="return confirm('¿Está seguro de eliminar esta nota?');">
                                    <i class="bi bi-trash-fill"></i>
                                </a>

                            </td>
                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>
    </div>

</div>

<script>
    // Función para calcular el promedio de las tres notas.
    // Esta operación se realiza en JavaScript antes de enviar a PHP.
    function calcularPromedio() {

        // Se obtiene la nota 1 desde el input.
        // parseFloat convierte el valor a número decimal.
        // Si está vacío, se toma como 0.
        let nota1 = parseFloat(document.getElementById('nota1').value) || 0;

        // Se obtiene la nota 2.
        let nota2 = parseFloat(document.getElementById('nota2').value) || 0;

        // Se obtiene la nota 3.
        let nota3 = parseFloat(document.getElementById('nota3').value) || 0;

        // Se calcula el promedio.
        let npromedio = (nota1 + nota2 + nota3) / 3;

        // Se coloca el resultado en el input promedio.
        // Este campo tiene name="promedio", por eso se enviará a PHP.
        document.getElementById('npromedio').value = npromedio.toFixed(2);
    }

    // Se ejecuta la función al cargar la página.
    // Esto sirve cuando se abre el formulario en modo edición.
    calcularPromedio();
</script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>