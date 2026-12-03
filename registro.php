<?php
require_once 'conexion.php';
require_once 'funciones.php';

$mensaje = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $num_control = trim($_POST['num_control'] ?? '');
    $nombre_completo = trim($_POST['nombre_completo'] ?? '');
    $carrera = trim($_POST['carrera'] ?? '');
    $semestre = (int) ($_POST['semestre'] ?? 0);

    if ($num_control === '' || $nombre_completo === '' || $carrera === '' || $semestre < 1) {
        $error = 'Completa todos los campos.';
    } else {
        try {
            $sql = "INSERT INTO alumnos (num_control, nombre_completo, carrera, semestre)
                    VALUES (:num_control, :nombre_completo, :carrera, :semestre)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':num_control' => $num_control,
                ':nombre_completo' => $nombre_completo,
                ':carrera' => $carrera,
                ':semestre' => $semestre,
            ]);
            $mensaje = 'Alumno guardado correctamente.';
        } catch (PDOException $e) {
            $error = 'Error al guardar: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Alumnos</title>
</head>
<body>
    <h2>Registrar Alumno</h2>
    <?php menu(); ?>

    <?php if ($mensaje !== ''): ?>
        <p style="color: green;"><?= htmlspecialchars($mensaje) ?></p>
    <?php endif; ?>

    <?php if ($error !== ''): ?>
        <p style="color: red;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST" action="">
        <label>Número de control:</label><br>
        <input type="text" name="num_control" required><br><br>

        <label>Nombre completo:</label><br>
        <input type="text" name="nombre_completo" required><br><br>

        <label>Carrera:</label><br>
        <input type="text" name="carrera" value="Ing. en Tecnologías de la Información y Comunicaciones" required><br><br>

        <label>Semestre:</label><br>
        <input type="number" name="semestre" min="1" max="12" required><br><br>

        <button type="submit">Guardar</button>
    </form>
</body>
</html>