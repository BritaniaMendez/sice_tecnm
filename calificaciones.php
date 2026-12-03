<?php
require_once 'conexion.php';
require_once 'funciones.php';

$mensaje = '';
$error = '';

$alumnos = $pdo->query("SELECT id_alumno, num_control, nombre_completo FROM alumnos ORDER BY nombre_completo")->fetchAll();
$asignaturas = $pdo->query("SELECT id_asignatura, clave, nombre, num_unidades FROM asignaturas ORDER BY nombre")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_alumno = (int) ($_POST['id_alumno'] ?? 0);
    $id_asignatura = (int) ($_POST['id_asignatura'] ?? 0);
    $periodo = trim($_POST['periodo'] ?? '');
    $u = [];
    $validas = true;
    foreach (['u1', 'u2', 'u3'] as $campo) {
        $v = $_POST[$campo] ?? '';
        if ($v === '' || !is_numeric($v) || $v < 0 || $v > 100) $validas = false;
        $u[$campo] = (float) $v;
    }

    $num_unidades = 3;
    foreach ($asignaturas as $a) {
        if ((int)$a['id_asignatura'] === $id_asignatura) $num_unidades = (int)$a['num_unidades'];
    }

    if ($id_alumno <= 0 || $id_asignatura <= 0 || $periodo === '') {
        $error = 'Selecciona alumno, asignatura y escribe el periodo.';
    } elseif (!$validas) {
        $error = 'Las calificaciones de cada unidad deben estar entre 0 y 100.';
    } else {
        $promedio = calcular_promedio($u['u1'], $u['u2'], $u['u3'], $num_unidades);
        $estatus = calcular_estatus($promedio);
        try {
            $stmt = $pdo->prepare(
                "INSERT INTO calificaciones (id_alumno, id_asignatura, periodo, u1, u2, u3, promedio_final, estatus)
                 VALUES (:al, :asig, :per, :u1, :u2, :u3, :prom, :est)
                 ON DUPLICATE KEY UPDATE u1 = VALUES(u1), u2 = VALUES(u2), u3 = VALUES(u3),
                     promedio_final = VALUES(promedio_final), estatus = VALUES(estatus)");
            $stmt->execute([
                ':al' => $id_alumno, ':asig' => $id_asignatura, ':per' => $periodo,
                ':u1' => $u['u1'], ':u2' => $u['u2'], ':u3' => $u['u3'],
                ':prom' => $promedio, ':est' => $estatus,
            ]);
            $mensaje = "Guardado. Promedio: $promedio - Estatus: $estatus";
        } catch (PDOException $e) {
            $error = 'Error al guardar calificación: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Captura de Calificaciones - SICE TecNM</title>
</head>
<body>
    <h2>Capturar Calificaciones por Unidad</h2>
    <?php menu(); ?>

    <?php if ($mensaje !== ''): ?><p style="color: green;"><?= htmlspecialchars($mensaje) ?></p><?php endif; ?>
    <?php if ($error !== ''): ?><p style="color: red;"><?= htmlspecialchars($error) ?></p><?php endif; ?>

    <form method="POST" action="">
        <label>Alumno:</label><br>
        <select name="id_alumno" required>
            <option value="">Selecciona un alumno</option>
            <?php foreach ($alumnos as $al): ?>
                <option value="<?= (int)$al['id_alumno'] ?>"><?= htmlspecialchars($al['num_control'] . ' - ' . $al['nombre_completo']) ?></option>
            <?php endforeach; ?>
        </select><br><br>

        <label>Asignatura:</label><br>
        <select name="id_asignatura" required>
            <option value="">Selecciona una asignatura</option>
            <?php foreach ($asignaturas as $a): ?>
                <option value="<?= (int)$a['id_asignatura'] ?>"><?= htmlspecialchars($a['clave'] . ' - ' . $a['nombre']) ?></option>
            <?php endforeach; ?>
        </select><br><br>

        <label>Periodo (ej. 2026-2):</label><br>
        <input type="text" name="periodo" value="2026-2" required><br><br>

        <label>Unidad 1:</label> <input type="number" step="0.01" min="0" max="100" name="u1" required><br><br>
        <label>Unidad 2:</label> <input type="number" step="0.01" min="0" max="100" name="u2" required><br><br>
        <label>Unidad 3:</label> <input type="number" step="0.01" min="0" max="100" name="u3" required><br><br>

        <p><small>El promedio y el estatus (APROBADO / NA, mínimo 70) se calculan automáticamente.</small></p>
        <button type="submit">Guardar calificación</button>
    </form>
</body>
</html>
