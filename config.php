<?php
// ============================================================
// DATOS DE CONEXIÓN  (es el único archivo que tienes que editar)
// ============================================================
// Datos de tu base de datos en ByetHost (los ves en el panel > MySQL Databases).
$servidor = "sql302.byethost7.com";   // MYSQL HOST NAME (en ByetHost NO es localhost)
$usuario  = "b7_43106733";            // MYSQL USER NAME
$clave    = "TU_CONTRASEÑA_VPANEL";   // <-- CAMBIA ESTO por la contraseña de tu vPanel
$bd       = "b7_43106733_recup";      // MYSQL DB NAME (la base que creaste en el panel)

// Si lo pruebas en XAMPP (tu PC) usa estos datos:
//   $servidor = "localhost";  $usuario = "root";  $clave = "";  $bd = "RecupData";

// Desde PHP 8.1, mysqli lanza excepciones cuando algo falla y la página se cae.
// Con esta línea lo desactivo: así mysqli_query() devuelve false si hay error
// y yo puedo mostrar un mensaje con if/else.
mysqli_report(MYSQLI_REPORT_OFF);
?>
