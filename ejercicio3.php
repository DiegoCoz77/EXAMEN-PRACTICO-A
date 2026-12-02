<?php
// ============================================================
// EJERCICIO 3: Crear la tabla Producto
// ============================================================
// IMPORTANTE: la tabla Categoria (ejercicio 4) debe existir antes,
// porque Producto tiene una llave foránea hacia ella.

include("conexion.php");   // trae la conexión ($conn)

// Sentencia SQL, campo por campo:
//   idProd      INT(6) NOT NULL AUTO_INCREMENT -> código del producto, se genera solo (1, 2, 3...)
//   nombre      VARCHAR(100) NULL              -> nombre del producto
//   punitario   DECIMAL(7,2) NULL              -> precio: 7 dígitos en total, 2 decimales (ej: 99999.99)
//   stock       INT(5) NULL                    -> unidades disponibles
//   descripcion TEXT NULL                      -> texto largo
//   foto        VARCHAR(60) NULL               -> solo el NOMBRE del archivo (foto1.jpg)
//   idcat       INT(2) NOT NULL                -> categoría; mismo tipo que Categoria.idcat
//   PRIMARY KEY (idProd)                       -> llave primaria
//   FOREIGN KEY (idcat) REFERENCES Categoria   -> idcat solo acepta valores que existan en Categoria
$sql = "CREATE TABLE Producto (
    idProd INT(6) NOT NULL AUTO_INCREMENT,
    nombre VARCHAR(100) NULL,
    punitario DECIMAL(7,2) NULL,
    stock INT(5) NULL,
    descripcion TEXT NULL,
    foto VARCHAR(60) NULL,
    idcat INT(2) NOT NULL,
    PRIMARY KEY (idProd),
    FOREIGN KEY (idcat) REFERENCES Categoria(idcat)
)";

// Ejecuto la sentencia y preparo el mensaje según el resultado.
if (mysqli_query($conn, $sql)) {
    $tipo    = "success";
    $mensaje = "La tabla <strong>Producto</strong> se creó correctamente.";
} elseif (mysqli_errno($conn) == 1050) {
    // Error 1050 = la tabla ya existe
    $tipo    = "info";
    $mensaje = "La tabla <strong>Producto</strong> ya existe (se creó antes).";
} else {
    $tipo    = "danger";
    $mensaje = "<strong>No se pudo crear la tabla:</strong> " . htmlspecialchars(mysqli_error($conn))
             . "<br><small>Recuerda ejecutar primero el ejercicio 4 (tabla Categoria).</small>";
}

// Leo la estructura de la tabla para mostrarla (DESCRIBE).
$campos = [];
$d = mysqli_query($conn, "DESCRIBE Producto");
if ($d) {
    while ($f = mysqli_fetch_assoc($d)) { $campos[] = $f; }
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
    <title>Ejercicio 3 | Examen de recuperación</title>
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
<header class="topbar py-2"><div class="container d-flex flex-wrap align-items-center gap-2"><a class="text-white fw-semibold text-decoration-none me-auto" href="index.html"><i class="bi bi-journal-code me-2"></i>Examen de recuperación</a><a class="btn btn-sm btn-outline-light" href="index.html"><i class="bi bi-list-ul me-1"></i>Índice</a><div class="d-flex flex-wrap gap-1"><a class="btn btn-sm btn-outline-light" href="ejercicio1.php" title="Ejercicio 1">1</a><a class="btn btn-sm btn-outline-light" href="ejercicio2.php" title="Ejercicio 2">2</a><a class="btn btn-sm btn-light" href="ejercicio3.php" title="Ejercicio 3">3</a><a class="btn btn-sm btn-outline-light" href="ejercicio4.php" title="Ejercicio 4">4</a><a class="btn btn-sm btn-outline-light" href="ejercicio5.php" title="Ejercicio 5">5</a><a class="btn btn-sm btn-outline-light" href="ejercicio6.php" title="Ejercicio 6">6</a><a class="btn btn-sm btn-outline-light" href="ejercicio7a.php" title="Ejercicio 7a">7a</a><a class="btn btn-sm btn-outline-light" href="ejercicio7b.php" title="Ejercicio 7b">7b</a></div></div></header>
<main class="container py-4">

<div class="hero-ex p-4 mb-3">
    <span class="badge bg-light text-primary mb-2">Ejercicio 3</span>
    <h2 class="mb-0">Crear la tabla Producto</h2>
</div>
<div class="enun p-3 mb-4 shadow-sm"><strong>Enunciado:</strong> Utiliza PHP para crear una tabla llamada <strong>Producto</strong> (PRIMARY KEY <code>idProd</code>, FOREIGN KEY <code>idcat</code>): idProd int(6) not null auto incremento, nombre varchar(100), punitario decimal(7,2), stock int(5), descripcion text, foto varchar(60) e idcat como llave foránea.</div>

<ul class="nav nav-tabs" role="tablist">
    <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-resultado" type="button"><i class="bi bi-play-circle me-1"></i>Resultado</button></li>
    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-codigo" type="button"><i class="bi bi-code-slash me-1"></i>Código</button></li>
</ul>
<div class="tab-content bg-white p-4 border border-top-0 rounded-bottom shadow-sm mb-4">
    <div class="tab-pane fade show active" id="tab-resultado">
                <div class="alert alert-<?= $tipo ?> d-flex align-items-center" role="alert">
                    <i class="bi bi-<?= $tipo == 'success' ? 'check-circle-fill' : ($tipo == 'info' ? 'info-circle-fill' : 'exclamation-triangle-fill') ?> fs-3 me-3"></i>
                    <div><?= $mensaje ?></div>
                </div>
                <h6 class="fw-bold">Sentencia SQL</h6>
                <pre class="sql"><?= htmlspecialchars($sql) ?></pre>
                <?php if (count($campos) > 0) { ?>
                <h6 class="fw-bold mt-4">Estructura de la tabla (DESCRIBE)</h6>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered align-middle mb-0">
                        <thead class="table-light"><tr><th>Campo</th><th>Tipo</th><th>Nulo</th><th>Clave</th><th>Extra</th></tr></thead>
                        <tbody>
                        <?php foreach ($campos as $c) { ?>
                            <tr><td><code><?= $c['Field'] ?></code></td><td><?= $c['Type'] ?></td><td><?= $c['Null'] ?></td><td><?= $c['Key'] ?></td><td><?= $c['Extra'] ?></td></tr>
                        <?php } ?>
                        </tbody>
                    </table>
                </div>
                <?php } ?>
    </div>
    <div class="tab-pane fade" id="tab-codigo">
        <h6 class="fw-bold">Código PHP</h6>
        <pre class="code"><?= htmlspecialchars($codigo_php) ?></pre>
    </div>
</div>
<div class="d-flex justify-content-between"><a class="btn btn-outline-secondary" href="ejercicio2.php"><i class="bi bi-arrow-left"></i> Ejercicio 2</a><a class="btn btn-primary" href="ejercicio4.php">Ejercicio 4 <i class="bi bi-arrow-right"></i></a></div>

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
