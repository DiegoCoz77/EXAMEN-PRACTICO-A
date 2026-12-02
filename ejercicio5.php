<?php
// ============================================================
// EJERCICIO 5: Formulario para registrar Producto + código PHP que inserta los datos
// ============================================================
// Este mismo archivo muestra el formulario (HTML) y, cuando se envía,
// recibe los datos y los inserta en la tabla Producto.

include("conexion.php");   // trae la conexión ($conn)

$tipo    = "";   // tipo de alerta: success, danger o warning
$mensaje = "";   // texto que se muestra al usuario
$idnuevo = 0;    // código que MySQL le asigna al producto nuevo

// 1) Cargo las categorías para la lista desplegable del formulario.
//    El usuario elige el nombre y el formulario envía el idcat (llave foránea).
$categorias = [];
$res = mysqli_query($conn, "SELECT idcat, nombcat FROM Categoria ORDER BY idcat");
if ($res) {
    while ($f = mysqli_fetch_assoc($res)) { $categorias[] = $f; }
}

// 2) Si el formulario fue enviado (método POST), inserto el producto.
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // $_POST es un arreglo con los datos del formulario; la clave es el "name" de cada input.
    // trim() quita espacios sobrantes; (float) e (int) convierten el texto a número.
    $nombre      = trim($_POST['nombre'] ?? '');
    $punitario   = (float) ($_POST['punitario'] ?? 0);
    $stock       = (int) ($_POST['stock'] ?? 0);
    $descripcion = trim($_POST['descripcion'] ?? '');
    $foto        = trim($_POST['foto'] ?? '');
    $idcat       = (int) ($_POST['idcat'] ?? 0);

    // mysqli_real_escape_string() limpia los textos (por ejemplo las comillas)
    // para que no rompan la sentencia SQL ni permitan inyección SQL.
    $nombre_s      = mysqli_real_escape_string($conn, $nombre);
    $descripcion_s = mysqli_real_escape_string($conn, $descripcion);
    $foto_s        = mysqli_real_escape_string($conn, $foto);

    // number_format fuerza el punto decimal (750.50) sin importar el idioma del servidor.
    $precio = number_format($punitario, 2, '.', '');

    // INSERT: no incluyo idProd porque es AUTO_INCREMENT (se genera solo).
    // Los TEXTOS van entre comillas simples y los NÚMEROS sin comillas.
    // El orden de los valores debe ser el mismo que el de las columnas.
    $sql = "INSERT INTO Producto (nombre, punitario, stock, descripcion, foto, idcat)
            VALUES ('$nombre_s', $precio, $stock, '$descripcion_s', '$foto_s', $idcat)";

    if ($nombre === '' || $foto === '' || $idcat <= 0) {
        $tipo    = "warning";
        $mensaje = "Faltan datos obligatorios (nombre, foto o categoría).";
    } elseif (mysqli_query($conn, $sql)) {
        // mysqli_insert_id() devuelve el idProd que MySQL acaba de generar.
        $idnuevo = mysqli_insert_id($conn);
        $tipo    = "success";
        $mensaje = "Producto registrado correctamente con el código <strong>$idnuevo</strong>.";
    } elseif (mysqli_errno($conn) == 1452) {
        // Error 1452 = llave foránea: el idcat no existe en Categoria.
        $tipo    = "danger";
        $mensaje = "La categoría <strong>$idcat</strong> no existe. Registra primero la categoría.";
    } else {
        $tipo    = "danger";
        $mensaje = "<strong>Error al registrar:</strong> " . htmlspecialchars(mysqli_error($conn));
    }
}

// 3) Leo los productos registrados para mostrarlos debajo del formulario.
$productos = [];
$lista = mysqli_query($conn, "SELECT idProd, nombre, punitario, stock, idcat FROM Producto ORDER BY idProd");
if ($lista) {
    while ($f = mysqli_fetch_assoc($lista)) { $productos[] = $f; }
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
    <title>Ejercicio 5 | Examen de recuperación</title>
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
<header class="topbar py-2"><div class="container d-flex flex-wrap align-items-center gap-2"><a class="text-white fw-semibold text-decoration-none me-auto" href="index.html"><i class="bi bi-journal-code me-2"></i>Examen de recuperación</a><a class="btn btn-sm btn-outline-light" href="index.html"><i class="bi bi-list-ul me-1"></i>Índice</a><div class="d-flex flex-wrap gap-1"><a class="btn btn-sm btn-outline-light" href="ejercicio1.php" title="Ejercicio 1">1</a><a class="btn btn-sm btn-outline-light" href="ejercicio2.php" title="Ejercicio 2">2</a><a class="btn btn-sm btn-outline-light" href="ejercicio3.php" title="Ejercicio 3">3</a><a class="btn btn-sm btn-outline-light" href="ejercicio4.php" title="Ejercicio 4">4</a><a class="btn btn-sm btn-light" href="ejercicio5.php" title="Ejercicio 5">5</a><a class="btn btn-sm btn-outline-light" href="ejercicio6.php" title="Ejercicio 6">6</a><a class="btn btn-sm btn-outline-light" href="ejercicio7a.php" title="Ejercicio 7a">7a</a><a class="btn btn-sm btn-outline-light" href="ejercicio7b.php" title="Ejercicio 7b">7b</a></div></div></header>
<main class="container py-4">

<div class="hero-ex p-4 mb-3">
    <span class="badge bg-light text-primary mb-2">Ejercicio 5</span>
    <h2 class="mb-0">Formulario para registrar Producto</h2>
</div>
<div class="enun p-3 mb-4 shadow-sm"><strong>Enunciado:</strong> Diseña un formulario en HTML para registrar <strong>Producto</strong> y escribe el código PHP para insertar los datos en la tabla.</div>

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
                <?php if (count($categorias) == 0) { ?>
                    <div class="alert alert-warning">No hay categorías registradas. Registra primero una en el <a href="ejercicio6.php">ejercicio 6</a>.</div>
                <?php } ?>

                <!--INICIO-CODIGO-->
                <!-- El formulario envía los datos por POST al mismo archivo (ejercicio5.php).
                     needs-validation es de Bootstrap: marca en rojo los campos vacíos. -->
                <form action="ejercicio5.php" method="post" class="needs-validation" novalidate>
                    <div class="row g-3">
                        <div class="col-12">
                            <label for="nombre" class="form-label fw-semibold">Nombre del producto</label>
                            <!-- name="nombre" es la clave con la que PHP lo recibe: $_POST['nombre'] -->
                            <input type="text" class="form-control" id="nombre" name="nombre" maxlength="100" placeholder="Ej: MONITOR SAMSUNG 7G" required>
                            <div class="invalid-feedback">Escribe el nombre.</div>
                        </div>
                        <div class="col-md-6">
                            <label for="punitario" class="form-label fw-semibold">Precio unitario</label>
                            <div class="input-group">
                                <span class="input-group-text">S/</span>
                                <!-- step="0.01" permite decimales con 2 cifras (750.50) -->
                                <input type="number" class="form-control" id="punitario" name="punitario" step="0.01" min="0" max="99999.99" placeholder="0.00" required>
                                <div class="invalid-feedback">Ingresa el precio.</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="stock" class="form-label fw-semibold">Stock</label>
                            <input type="number" class="form-control" id="stock" name="stock" min="0" max="99999" placeholder="0" required>
                            <div class="invalid-feedback">Ingresa el stock.</div>
                        </div>
                        <div class="col-12">
                            <label for="descripcion" class="form-label fw-semibold">Descripción</label>
                            <textarea class="form-control" id="descripcion" name="descripcion" rows="3" placeholder="Describe el producto" required></textarea>
                            <div class="invalid-feedback">Escribe la descripción.</div>
                        </div>
                        <div class="col-md-6">
                            <label for="foto" class="form-label fw-semibold">Foto (nombre del archivo)</label>
                            <input type="text" class="form-control" id="foto" name="foto" maxlength="60" placeholder="foto1.jpg" required>
                            <div class="invalid-feedback">Escribe el nombre de la foto.</div>
                        </div>
                        <div class="col-md-6">
                            <label for="idcat" class="form-label fw-semibold">Categoría (idcat)</label>
                            <!-- Es la llave foránea: el value de cada opción es el idcat -->
                            <select class="form-select" id="idcat" name="idcat" required>
                                <option value="">Selecciona...</option>
                                <?php foreach ($categorias as $c) { ?>
                                    <option value="<?= $c['idcat'] ?>"><?= $c['idcat'] ?> - <?= htmlspecialchars($c['nombcat']) ?></option>
                                <?php } ?>
                            </select>
                            <div class="invalid-feedback">Elige una categoría.</div>
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Registrar producto</button>
                        <button type="reset" class="btn btn-outline-secondary">Limpiar</button>
                    </div>
                </form>
                <!--FIN-CODIGO-->

                <h6 class="fw-bold mt-5">Tabla: Producto (<?= count($productos) ?> registros)</h6>
                <div class="table-responsive">
                    <table class="table table-sm table-striped table-bordered align-middle mb-0">
                        <thead class="table-light"><tr><th>idProd</th><th>nombre</th><th>punitario</th><th>stock</th><th>idcat</th></tr></thead>
                        <tbody>
                        <?php if (count($productos) == 0) { ?>
                            <tr><td colspan="5" class="text-center text-muted">Aún no hay productos.</td></tr>
                        <?php } ?>
                        <?php foreach ($productos as $p) { ?>
                            <tr><td><?= $p['idProd'] ?></td><td><?= htmlspecialchars($p['nombre']) ?></td><td><?= $p['punitario'] ?></td><td><?= $p['stock'] ?></td><td><?= $p['idcat'] ?></td></tr>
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
<div class="d-flex justify-content-between"><a class="btn btn-outline-secondary" href="ejercicio4.php"><i class="bi bi-arrow-left"></i> Ejercicio 4</a><a class="btn btn-primary" href="ejercicio6.php">Ejercicio 6 <i class="bi bi-arrow-right"></i></a></div>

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
