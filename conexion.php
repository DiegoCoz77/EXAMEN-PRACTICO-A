<?php
// ============================================================
// EJERCICIO 2: Conexión a la base de datos RecupData
// con manejo de errores de conexión
// ============================================================
// Este archivo lo incluyen todos los demás ejercicios con include("conexion.php"),
// así no repito el código de conexión en cada uno.

// Traigo los datos de conexión ($servidor, $usuario, $clave y $bd) desde config.php
include("config.php");

// mysqli_connect() abre la conexión con MySQL.
// Parámetros: servidor, usuario, contraseña y nombre de la base de datos.
$conn = mysqli_connect($servidor, $usuario, $clave, $bd);

// MANEJO DE ERRORES: si la conexión falla, $conn vale false.
// El signo ! significa "no", o sea: "si NO hay conexión".
if (!$conn) {
    // die() muestra el mensaje y DETIENE el script, para que no siga ejecutando
    // consultas sin conexión.
    // mysqli_connect_error() devuelve el motivo real del fallo
    // (contraseña incorrecta, base de datos que no existe, servidor apagado...).
    die("<div style='font-family:sans-serif;background:#f8d7da;color:#842029;padding:18px;margin:25px;border-radius:10px'>
            <strong>Error de conexión:</strong> " . htmlspecialchars(mysqli_connect_error()) . "</div>");
}

// Uso utf8mb4 para que se guarden y se vean bien las tildes y la ñ.
mysqli_set_charset($conn, "utf8mb4");

// Si el programa llega hasta aquí, la conexión fue exitosa
// y la variable $conn queda lista para usarse.
?>
