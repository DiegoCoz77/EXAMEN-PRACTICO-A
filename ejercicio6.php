<?php
// ============================================================
// EJERCICIO 6: Formulario para registrar Categoria + código PHP que inserta los datos
// ============================================================
// Este mismo archivo muestra el formulario (HTML) y, cuando se envía,
// recibe el dato y lo inserta en la tabla Categoria.

include("conexion.php");   // trae la conexión ($conn)

$tipo    = "";   // tipo de alerta: success, danger o warning
$mensaje = "";   // texto que se muestra al usuario

// Si el formulario fue enviado (método POST), inserto la categoría.
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // $_POST es un arreglo con los datos del formulario; la clave es el "name" del input.
    // trim() quita los espacios sobrantes al inicio y al final.
    $nombcat = trim($_POST['nombcat'] ?? '');

    // mysqli_real_escape_string() limpia el texto (por ejemplo las comillas)
    // para que no rompa la sentencia SQL ni permita inyección SQL.
    $nombcat_s = mysqli_real_escape_string($conn, $nombcat);

    // INSERT: no incluyo idcat porque es AUTO_INCREMENT (MySQL le pone el número solo).
    // El texto va entre comillas simples.
    $sql = "INSERT INTO Categoria (nombcat) VALUES ('$nombcat_s')";

    if ($nombcat === '') {
        $tipo    = "warning";
        $mensaje = "El nombre de la categoría está vacío.";
    } elseif (mysqli_query($conn, $sql)) {
        // mysqli_insert_id() devuelve el idcat que MySQL acaba de generar.
        $tipo    = "success";
        $mensaje = "Categoría registrada correctamente con el código <strong>" . mysqli_insert_id($conn) . "</strong>.";
    } else {
        $tipo    = "danger";
        $mensaje = "<strong>Error al registrar:</strong> " . htmlspecialchars(mysqli_error($conn));
    }
}

// Leo las categorías registradas para mostrarlas debajo del formulario.
$categorias = [];
$lista = mysqli_query($conn, "SELECT idcat, nombcat FROM Categoria ORDER BY idcat");
if ($lista) {
    while ($f = mysqli_fetch_assoc($lista)) { $categorias[] = $f; }
}

// Cierro la conexión.
mysqli_close($conn);
?>
<?php
// ---- Esto solo sirve para la pestaña "Código": lee este mismo archivo y muestra el código de arriba ----
$__src = file_get_contents(__FILE__);
$codigo_php = trim(substr($__src, 0, strpos($__src, '?' . '>') + 2));   // primer bloque PHP del archivo
$__m1 = '<!--INICIO' . '-CODIGO-->';
$__m2 = '<!--FIN' . '-CODIGO-->';
$__i = strpos($__src, $__m1);
$__f = strpos($__src, $__m2);
$codigo_html = ($__i !== false && $__f !== false) ? trim(substr($__src, $__i + strlen($__m1), $__f - $__i - strlen($__m1))) : '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ejercicio 6 | Examen de recuperación</title>
    <!-- Bootstrap 5 e íconos desde CDN (necesita internet) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: #f1f5f9; min-height: 100vh; display: flex; flex-direction: column; color: #1e293b; }
        main { flex: 1; }
        .topbar { background: #0f172a; }
        .hero-ex { background: linear-gradient(135deg, #1e3a8a, #2563eb); color: #fff; border-radius: 16px; }
        .hero-index { background: linear-gradient(135deg, #0f172a, #1e3a8a 60%, #2563eb); color: #fff; border-radius: 18px; }
        .enun { background: #fff; border-left: 5px solid #2563eb; border-radius: 0 12px 12px 0; }
        pre.code, pre.sql { background: #0f172a; color: #e2e8f0; padding: 16px; border-radius: 10px; font-size: .84rem; white-space: pre; overflow-x: auto; }
        pre.sql { white-space: pre-wrap; }
        .nav-tabs .nav-link { color: #475569; }
        .nav-tabs .nav-link.active { font-weight: 600; color: #1e3a8a; }
        .toc-num { width: 46px; height: 46px; border-radius: 12px; background: #e0e7ff; color: #1e3a8a; font-weight: 700; display: flex; align-items: center; justify-content: center; flex: none; }
        .list-group-item-action:hover .toc-num { background: #2563eb; color: #fff; }
        .toc-title { font-size: .8rem; letter-spacing: .08em; text-transform: uppercase; color: #64748b; font-weight: 700; }
        footer { color: #64748b; font-size: .85rem; }
    </style>
</head>
<body>
<header class="topbar py-2"><div class="container d-flex flex-wrap align-items-center gap-2"><a class="text-white fw-semibold text-decoration-none me-auto" href="index.html"><i class="bi bi-journal-code me-2"></i>Examen de recuperación</a><a class="btn btn-sm btn-outline-light" href="index.html"><i class="bi bi-list-ul me-1"></i>Índice</a><div class="d-flex flex-wrap gap-1"><a class="btn btn-sm btn-outline-light" href="ejercicio1.php" title="Ejercicio 1">1</a><a class="btn btn-sm btn-outline-light" href="ejercicio2.php" title="Ejercicio 2">2</a><a class="btn btn-sm btn-outline-light" href="ejercicio3.php" title="Ejercicio 3">3</a><a class="btn btn-sm btn-outline-light" href="ejercicio4.php" title="Ejercicio 4">4</a><a class="btn btn-sm btn-outline-light" href="ejercicio5.php" title="Ejercicio 5">5</a><a class="btn btn-sm btn-light" href="ejercicio6.php" title="Ejercicio 6">6</a><a class="btn btn-sm btn-outline-light" href="ejercicio7a.php" title="Ejercicio 7a">7a</a><a class="btn btn-sm btn-outline-light" href="ejercicio7b.php" title="Ejercicio 7b">7b</a></div></div></header>
<main class="container py-4">

<div class="hero-ex p-4 mb-3">
    <span class="badge bg-light text-primary mb-2">Ejercicio 6</span>
    <h2 class="mb-0">Formulario para registrar Categoria</h2>
</div>
<div class="enun p-3 mb-4 shadow-sm"><strong>Enunciado:</strong> Diseña un formulario en HTML para registrar <strong>Categoria</strong> y escribe el código PHP para insertar los datos en la tabla.</div>

<ul class="nav nav-tabs" role="tablist">
    <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-resultado" type="button"><i class="bi bi-play-circle me-1"></i>Resultado</button></li>
    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-codigo" type="button"><i class="bi bi-code-slash me-1"></i>Código</button></li>
</ul>
<div class="tab-content bg-white p-4 border border-top-0 rounded-bottom shadow-sm mb-4">
    <div class="tab-pane fade show active" id="tab-resultado">
                <?php if ($mensaje != "") { ?>
                <div class="alert alert-<?= $tipo ?> d-flex align-items-center" role="alert">
                    <i class="bi bi-<?= $tipo == 'success' ? 'check-circle-fill' : ($tipo == 'info' ? 'info-circle-fill' : 'exclamation-triangle-fill') ?> fs-3 me-3"></i>
                    <div><?= $mensaje ?></div>
                </div>
                <?php } ?>

                <!--INICIO-CODIGO-->
                <!-- El formulario envía los datos por POST al mismo archivo (ejercicio6.php).
                     needs-validation es de Bootstrap: marca en rojo los campos vacíos. -->
                <form action="ejercicio6.php" method="post" class="needs-validation" novalidate>
                    <label for="nombcat" class="form-label fw-semibold">Nombre de la categoría (nombcat)</label>
                    <div class="input-group mb-1">
                        <!-- name="nombcat" es la clave con la que PHP lo recibe: $_POST['nombcat'] -->
                        <input type="text" class="form-control" id="nombcat" name="nombcat" maxlength="50" placeholder="Ej: IMPRESORA LASER" required>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Registrar</button>
                        <div class="invalid-feedback">Escribe el nombre de la categoría.</div>
                    </div>
                    <div class="form-text">Máximo 50 caracteres. El código (idcat) se genera automáticamente.</div>
                </form>
                <!--FIN-CODIGO-->

                <h6 class="fw-bold mt-5">Tabla: Categoria (<?= count($categorias) ?> registros)</h6>
                <div class="table-responsive">
                    <table class="table table-sm table-striped table-bordered align-middle mb-0">
                        <thead class="table-light"><tr><th style="width:100px">idcat</th><th>nombcat</th></tr></thead>
                        <tbody>
                        <?php if (count($categorias) == 0) { ?>
                            <tr><td colspan="2" class="text-center text-muted">Aún no hay categorías.</td></tr>
                        <?php } ?>
                        <?php foreach ($categorias as $c) { ?>
                            <tr><td><?= $c['idcat'] ?></td><td><?= htmlspecialchars($c['nombcat']) ?></td></tr>
                        <?php } ?>
                        </tbody>
                    </table>
                </div>
    </div>
    <div class="tab-pane fade" id="tab-codigo">
        <h6 class="fw-bold">Código PHP</h6>
        <pre class="code"><?= htmlspecialchars($codigo_php) ?></pre>
                <h6 class="fw-bold mt-4">Formulario HTML</h6>
                <pre class="code"><?= htmlspecialchars($codigo_html) ?></pre>
    </div>
</div>
<div class="d-flex justify-content-between"><a class="btn btn-outline-secondary" href="ejercicio5.php"><i class="bi bi-arrow-left"></i> Ejercicio 5</a><a class="btn btn-primary" href="ejercicio7a.php">Ejercicio 7a <i class="bi bi-arrow-right"></i></a></div>

</main>
<footer class="py-3 text-center">Examen práctico de recuperación &middot; PHP + MySQL</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Validación visual de Bootstrap: marca los campos vacíos al enviar el formulario
    document.querySelectorAll('.needs-validation').forEach(function (f) {
        f.addEventListener('submit', function (e) {
            if (!f.checkValidity()) { e.preventDefault(); e.stopPropagation(); }
            f.classList.add('was-validated');
        });
    });
</script>
</body>
</html>
