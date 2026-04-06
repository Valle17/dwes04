<?php

include_once __DIR__ . '/vendor/autoload.php';

use VRF04\controlador\Controladores;
use Smarty;


session_start();

// ----------------------------------------------
// Conexión a la BD
// ----------------------------------------------
$host = '127.0.0.1';
$db = 'dwes04';
$user = 'root';
$pass = '1234';

$dsn = 'mysql:host=' . $host . ';port=3307' . ';dbname=' . $db. ';charset=utf8mb4';
try{
    
    $pdo = new PDO($dsn, $user, $pass);
    echo 'Conexion correcta'; //Comprobación
} catch (PDOException $e){
    echo 'Error: ' . $e->getMessage();
}


//Configuramos Smarty:
$smarty = new Smarty();
$smarty->template_dir = __DIR__ . '/plantillasvrf';
$smarty->compile_dir = __DIR__ . 'tmp/compiled_templates';
$smarty->cache_dir = __DIR__ . 'tmp/smarty_cache';

// ---- Enrutamiento ------------------------------------------------------------
$accion = filter_input(INPUT_GET, 'accion', FILTER_SANITIZE_SPECIAL_CHARS) ?? '';
$esPost = $_SERVER['REQUEST_METHOD'] === 'POST';
$esGet  = $_SERVER['REQUEST_METHOD'] === 'GET';
 
switch ($accion) {
 
    // Mostrar formulario para añadir nueva película (solo GET)
    case 'nueva_pelicula_form_VRF':
        if ($esGet) {
            Controladores::nuevaPeliculaForm($pdo, $smarty);
        } else {
            Controladores::errorAccion($smarty);
        }
        break;
 
    // Guardar nueva película (solo POST)
    case 'nueva_pelicula_guardar_VRF':
        if ($esPost) {
            Controladores::nuevaPeliculaGuardar($pdo, $smarty);
        } else {
            Controladores::errorAccion($smarty);
        }
        break;
 
    // Mostrar formulario de confirmación de borrado (solo POST)
    case 'borrar_pelicula_form_VRF':
        if ($esPost) {
            Controladores::borrarPeliculaForm($pdo, $smarty);
        } else {
            Controladores::errorAccion($smarty);
        }
        break;
 
    // Ejecutar borrado definitivo (solo POST)
    case 'borrar_pelicula_confirmacion_VRF':
        if ($esPost) {
            Controladores::borrarPeliculaConfirmacion($pdo, $smarty);
        } else {
            Controladores::errorAccion($smarty);
        }
        break;
 
    // Ruta por defecto: listado de películas
    default:
        Controladores::listadoPeliculas($pdo, $smarty);
        break;
}