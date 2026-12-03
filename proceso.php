<?php
require_once 'conexion.php';
require_once 'funciones.php';
$d = cargar_acta($pdo);
$s = $d['stats'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Proceso - SICE TecNM</title>
</head>
<body>
    <h2>Proceso: promedios, estatus y estadísticas del grupo</h2>
    <?php menu(); formulario_filtros($d, 'proceso.php'); ?>

    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr><th>No. Control</th><th>Alumno</th><th>U1</th><th>U2</th><th>U3</th><th>Promedio</th><th>Estatus</th><th>Situación</th></tr>
        </thead>
        <tbody>
            <?php foreach ($d['filas'] as $f): ?>
                <tr>
                    <td><?= htmlspecialchars($f['num_control']) ?></td>
                    <td><?= htmlspecialchars($f['nombre_completo']) ?></td>
                    <td><?= $f['u1'] ?></td><td><?= $f['u2'] ?></td><td><?= $f['u3'] ?></td>
                    <td><strong><?= number_format($f['promedio'], 2) ?></strong></td>
                    <td style="color: <?= $f['estatus'] === 'APROBADO' ? 'green' : 'red' ?>;"><?= $f['estatus'] ?></td>
                    <td><?= $f['situacion'] ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$d['filas']): ?><tr><td colspan="8">Sin calificaciones para este filtro.</td></tr><?php endif; ?>
        </tbody>
    </table>

    <h3>Resumen del grupo</h3>
    <ul>
        <li>Alumnos: <?= $s['total'] ?></li>
        <li>Aprobados: <?= $s['aprobados'] ?></li>
        <li>Promedio grupal: <?= number_format($s['prom_grupal'], 2) ?></li>
        <li>Porcentaje de aprobación: <?= $s['pct_aprob'] ?>%</li>
    </ul>
    <p><small>Situación: ESPECIAL si el promedio está entre 60 y 69.99; RECURSAMIENTO si es menor a 60.</small></p>
</body>
</html>
