<?php
require_once 'conexion.php';
require_once 'funciones.php';
$d = cargar_acta($pdo);
$s = $d['stats'];

// Exportación a CSV con BOM UTF-8 (para que Excel respete acentos)
if (isset($_GET['csv'])) {
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="acta_' . preg_replace('/[^A-Za-z0-9_-]/', '', $d['periodo']) . '.csv"');
    echo "\xEF\xBB\xBF";
    $out = fopen('php://output', 'w');
    fputcsv($out, ['No. Control', 'Alumno', 'U1', 'U2', 'U3', 'Promedio', 'Estatus', 'Situacion']);
    foreach ($d['filas'] as $f) {
        fputcsv($out, [$f['num_control'], $f['nombre_completo'], $f['u1'], $f['u2'], $f['u3'],
                       number_format($f['promedio'], 2, '.', ''), $f['estatus'], $f['situacion']]);
    }
    fclose($out);
    exit;
}
$qs = http_build_query(['id_asignatura' => $d['id_asig'], 'periodo' => $d['periodo']]);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Acta de Calificaciones - SICE TecNM</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .encabezado { text-align: center; border-bottom: 3px solid #1b396a; margin-bottom: 12px; }
        .encabezado h1 { font-size: 18px; margin: 4px; color: #1b396a; }
        .encabezado h2 { font-size: 14px; margin: 4px; }
        table { border-collapse: collapse; width: 100%; }
        th { background: #1b396a; color: #fff; }
        th, td { border: 1px solid #333; padding: 5px; font-size: 13px; }
        .firmas { display: flex; justify-content: space-around; margin-top: 70px; }
        .firma { border-top: 1px solid #000; width: 220px; text-align: center; padding-top: 4px; }
        @media print {
            .no-print { display: none !important; }
            th { background: #ddd !important; color: #000 !important; }
            @page { margin: 1.5cm; }
        }
    </style>
</head>
<body>
    <?php menu(); formulario_filtros($d, 'reporte.php'); ?>
    <p class="no-print">
        <button onclick="window.print()">Imprimir acta</button>
        <a href="reporte.php?<?= $qs ?>&csv=1">Exportar a CSV</a>
    </p>

    <div class="encabezado">
        <h1>TECNOLÓGICO NACIONAL DE MÉXICO</h1>
        <h2>Acta de Calificaciones</h2>
        <p>
            Asignatura: <?= htmlspecialchars(($d['asig']['clave'] ?? '') . ' - ' . ($d['asig']['nombre'] ?? '')) ?>
            &nbsp;|&nbsp; Periodo: <?= htmlspecialchars($d['periodo']) ?>
        </p>
    </div>

    <table>
        <thead>
            <tr><th>No.</th><th>No. Control</th><th>Alumno</th><th>U1</th><th>U2</th><th>U3</th><th>Promedio</th><th>Estatus</th></tr>
        </thead>
        <tbody>
            <?php foreach ($d['filas'] as $i => $f): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= htmlspecialchars($f['num_control']) ?></td>
                    <td><?= htmlspecialchars($f['nombre_completo']) ?></td>
                    <td><?= $f['u1'] ?></td><td><?= $f['u2'] ?></td><td><?= $f['u3'] ?></td>
                    <td><?= number_format($f['promedio'], 2) ?></td>
                    <td><?= $f['estatus'] ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <p>Promedio grupal: <strong><?= number_format($s['prom_grupal'], 2) ?></strong> &nbsp;|&nbsp;
       Aprobación: <strong><?= $s['pct_aprob'] ?>%</strong> (<?= $s['aprobados'] ?> de <?= $s['total'] ?>)</p>

    <div class="firmas">
        <div class="firma">Docente</div>
        <div class="firma">Jefe de División / Departamento</div>
    </div>
</body>
</html>
