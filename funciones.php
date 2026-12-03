<?php
// Reglas de evaluación (escala TecNM 0-100)
const CALIF_APROBATORIA = 70;
const CALIF_ESPECIAL_MIN = 60;

function calcular_promedio(float $u1, float $u2, float $u3, int $num_unidades): float {
    $n = max(1, min(3, $num_unidades));
    $suma = [$u1, $u2, $u3];
    return round(array_sum(array_slice($suma, 0, $n)) / $n, 2);
}

function calcular_estatus(float $promedio): string {
    return $promedio >= CALIF_APROBATORIA ? 'APROBADO' : 'NA';
}

// Detección de recursamiento / especial
function calcular_situacion(float $promedio): string {
    if ($promedio >= CALIF_APROBATORIA) return '-';
    return $promedio >= CALIF_ESPECIAL_MIN ? 'ESPECIAL' : 'RECURSAMIENTO';
}

function menu(): void {
    echo '<p class="no-print"><a href="registro.php">Registrar alumno</a> | '
       . '<a href="calificaciones.php">Capturar calificaciones</a> | '
       . '<a href="proceso.php">Proceso</a> | '
       . '<a href="reporte.php">Acta / Reportes</a> | '
       . '<a href="consulta.php">Consultar alumnos</a></p>';
}

// Devuelve filtros elegidos, listas para los selects y el acta con cálculos
function cargar_acta(PDO $pdo): array {
    $asignaturas = $pdo->query("SELECT id_asignatura, clave, nombre, num_unidades FROM asignaturas ORDER BY nombre")->fetchAll();
    $periodos = $pdo->query("SELECT DISTINCT periodo FROM calificaciones ORDER BY periodo DESC")->fetchAll(PDO::FETCH_COLUMN);

    $id_asig = (int) ($_GET['id_asignatura'] ?? ($asignaturas[0]['id_asignatura'] ?? 0));
    $periodo = trim($_GET['periodo'] ?? ($periodos[0] ?? ''));

    $asig = null;
    foreach ($asignaturas as $a) {
        if ((int) $a['id_asignatura'] === $id_asig) $asig = $a;
    }

    $filas = [];
    if ($asig && $periodo !== '') {
        $stmt = $pdo->prepare(
            "SELECT al.num_control, al.nombre_completo, c.u1, c.u2, c.u3
             FROM calificaciones c
             JOIN alumnos al ON al.id_alumno = c.id_alumno
             WHERE c.id_asignatura = :a AND c.periodo = :p
             ORDER BY al.nombre_completo");
        $stmt->execute([':a' => $id_asig, ':p' => $periodo]);
        foreach ($stmt->fetchAll() as $r) {
            $r['promedio'] = calcular_promedio((float)$r['u1'], (float)$r['u2'], (float)$r['u3'], (int)$asig['num_unidades']);
            $r['estatus'] = calcular_estatus($r['promedio']);
            $r['situacion'] = calcular_situacion($r['promedio']);
            $filas[] = $r;
        }
    }

    $total = count($filas);
    $aprobados = count(array_filter($filas, fn($f) => $f['estatus'] === 'APROBADO'));
    $stats = [
        'total' => $total,
        'aprobados' => $aprobados,
        'prom_grupal' => $total ? round(array_sum(array_column($filas, 'promedio')) / $total, 2) : 0,
        'pct_aprob' => $total ? round($aprobados * 100 / $total, 1) : 0,
    ];
    return compact('asignaturas', 'periodos', 'id_asig', 'periodo', 'asig', 'filas', 'stats');
}

function formulario_filtros(array $d, string $accion): void { ?>
    <form method="GET" action="<?= $accion ?>" class="no-print">
        <label>Asignatura:</label>
        <select name="id_asignatura">
            <?php foreach ($d['asignaturas'] as $a): ?>
                <option value="<?= (int)$a['id_asignatura'] ?>" <?= (int)$a['id_asignatura'] === $d['id_asig'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($a['clave'] . ' - ' . $a['nombre']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <label>Periodo:</label>
        <select name="periodo">
            <?php foreach ($d['periodos'] as $p): ?>
                <option value="<?= htmlspecialchars($p) ?>" <?= $p === $d['periodo'] ? 'selected' : '' ?>><?= htmlspecialchars($p) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Filtrar</button>
    </form>
<?php }
