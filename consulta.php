<?php
require_once 'conexion.php';

$sql = "SELECT id_alumno, num_control, nombre_completo, carrera, semestre
        FROM alumnos
        ORDER BY id_alumno ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$alumnos = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Consulta de Alumnos - SICE TecNM</title>
</head>
<body>
    <h2>Alumnos Registrados</h2>
    <p><a href="registro.php">Registrar nuevo alumno</a> | <a href="calificaciones.php">Registrar calificaciones</a></p>

    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>No. Control</th>
                <th>Nombre completo</th>
                <th>Carrera</th>
                <th>Semestre</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($alumnos as $alumno): ?>
                <tr>
                    <td><?= htmlspecialchars($alumno['id_alumno']) ?></td>
                    <td><?= htmlspecialchars($alumno['num_control']) ?></td>
                    <td><?= htmlspecialchars($alumno['nombre_completo']) ?></td>
                    <td><?= htmlspecialchars($alumno['carrera']) ?></td>
                    <td><?= htmlspecialchars($alumno['semestre']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>