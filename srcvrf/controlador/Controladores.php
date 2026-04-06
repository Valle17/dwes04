<?php
namespace VRF04\controlador;

use PDO;
use Smarty;
use VRF04\modelo\Pelicula;
use VRF04\modelo\Peliculas;
use VRF04\modelo\Generos;
use VRF04\servicios\DBResult;

/**
 * Clase Controladora.
 *
 * La función de los controladores será en nuestro caso procesar los datos recibidos, determinar como modificar el modelo y enviar los datos necesario recibidos del modelo a la vista.
 *
 * @author Valle Ruiz
 */
class Controladores {

    //Columnas para ordenar
    private const COLUMNAS = ['titulo', 'anio', 'duracion'];
    //Órden
    private const ORDEN = ['ASC', 'DESC'];

    /**
     * Controlador por defecto
     * Se mostrará un listado de películas ordenado donde se incluirán todos los datos de la base de datos para cada película (incluido id)
     * 
     * Caso A) NO se reciben datos vía POST o los datos recibidos son incorrectos
     *      Se muestra un listado de todas las películas de la BD sin ordenar y un formulario para indicar como ordenar.
     *      El formulario tendrá como destino la ruta por defecto
     * 
     * Caso B) SI se recibe vía POST el orden (y opcionalmente la columna si se puede seleccionar más de una) los datos se mostrarán en función del orden indicado para la columna indicado.
     *      Si el orden recibido no es válido, se mostrará un mensaje de error y se listará como en el A). En cualquier caso, se volverá a mostrar el formulario para ordenar.
     * 
     * @param PDO $pdo Conexión activa a la base de datos.
     * @param Smarty $smarty Instancia de Smarty para renderizar la plantilla.
     * @return void
     */  
    public static function listadoPeliculas (PDO $pdo, Smarty $smarty): void {
        $columna = null;
        $orden = null;
        $errorOrden = false;
        $ordenado = false;

        //Caso B
        if($_SERVER['REQUEST_METHOD'] === 'POST'){

            $columnaPost = filter_input(INPUT_POST, 'columna', FILTER_SANITIZE_SPECIAL_CHARS);
            $ordenPost = filter_input(INPUT_POST, 'orden', FILTER_SANITIZE_SPECIAL_CHARS);

            if($ordenPost !== null){
                $ordenPost = strtoupper(trim($ordenPost));
            } else {
                $ordenPost = null;
            }

            if($columnaPost !== null){
                $columnaPost = strtolower(trim($columnaPost));
            } else {
                $columnaPost = null;
            }

            if ($columnaPost !== null && in_array($columnaPost, self::COLUMNAS, true) && $ordenPost !== null && in_array($ordenPost, self::ORDEN, true)){
                //Datos validos. Se guardan en sesión
                $_SESSION['columna_orden'] = $columnaPost; 
                $_SESSION['orden'] = $ordenPost;
                $columna = $columnaPost;
                $orden = $ordenPost;
                $ordenado = true;
            } else {
                //Datos no válidos. Se muestra mensaje de error y se listará como en caso A. 
                $errorOrden = true;
                unset($_SESSION['columna_orden'], $_SESSION['orden']);
            }

        } else {
            //CASO A
            if(isset($_SESSION['columna_orden'], $_SESSION['orden']) && in_array($_SESSION['columna_orden'], self::COLUMNAS, true) && in_array($_SESSION['orden'], self::ORDEN, true)){
                $columna = $_SESSION['columna_orden'];
                $orden = $_SESSION['orden'];
                $ordenado = true;
            }
        }

        //-------------------Obtener peliculas de modelo-----------------
        $resultadoPeliculas = Peliculas::listar($pdo);

        $peliculas = [];
        $errorModelo = false;

        if ($resultadoPeliculas instanceof DBResult){
            $errorModelo = true; 
        } else {
            $peliculas = $resultadoPeliculas;

            if($ordenado && $columna !== null && $orden !== null && count($peliculas) > 0){                
                usort($peliculas, function ($a, $b) use ($columna, $orden) {
                    $getter = 'get' . ucfirst($columna);
                    $valA = $a->$getter();
                    $valB = $b->$getter();
                    return $orden === 'DESC' ? $valB <=> $valA : $valA <=> $valB;
                });
            }
        }
        
        // ----------------- Obtener géneros ---------------
        $mapaGeneros = [];
        $resultadoGeneros = Generos::listar($pdo);
 
        if (is_array($resultadoGeneros)) {
            foreach ($resultadoGeneros as $genero) {
                $mapaGeneros[$genero->getId()] = $genero->getNombre();
            }
        }


        // ---- Pasar variables a Smarty y mostrar plantilla -------------------
        $smarty->assign('peliculas',     $peliculas);
        $smarty->assign('mapaGeneros',   $mapaGeneros);
        $smarty->assign('errorModelo',   $errorModelo);
        $smarty->assign('errorOrden',    $errorOrden);
        $smarty->assign('columnaActual', $columna ?? '');
        $smarty->assign('ordenActual',   $orden   ?? '');
 
        $smarty->display('listado_peliculas.tpl');

    }

    /**
     * Muestra el formulario para añadir una nueva película.
     *
     * Obtiene los géneros de la base de datos para mostrarlos en el formulario.
     *
     * @param PDO $pdo Conexión activa a la base de datos.
     * @param Smarty $smarty Instancia de Smarty para renderizar la plantilla.
     * @return void
     */
    public static function nuevaPeliculaForm(PDO $pdo, Smarty $smarty): void {
        // Obtener géneros para el select del formulario
        $generos     = [];
        $errorModelo = false;
 
        $resultadoGeneros = Generos::listar($pdo);
 
        if ($resultadoGeneros instanceof DBResult) {
            $errorModelo = true;
        } else {
            $generos = $resultadoGeneros;
        }
 
        $smarty->assign('generos', $generos);
        $smarty->assign('errorModelo', $errorModelo);
        $smarty->assign('errores', []);
        $smarty->assign('titulo', '');
        $smarty->assign('direccion', '');
        $smarty->assign('duracion', '');
        $smarty->assign('argumento', '');
        $smarty->assign('anio', '');
        $smarty->assign('idGenero', null);
 
        $smarty->display('form_nueva_pelicula.tpl');
    }


    /**
     * Procesa el formulario de nueva película y la guarda en la base de datos.
     *
     * Valida y sanea los datos recibidos por POST. Si hay errores vuelve al
     * formulario con los mensajes de error. Si los datos son correctos guarda
     * la película y muestra el id generado.
     *
     * @param PDO $pdo Conexión activa a la base de datos.
     * @param Smarty $smarty Instancia de Smarty para renderizar la plantilla.
     * @return void
     */
    public static function nuevaPeliculaGuardar(PDO $pdo, Smarty $smarty): void {
 
        $titulo    = filter_input(INPUT_POST, 'titulo',    FILTER_SANITIZE_SPECIAL_CHARS);
        $idGenero  = filter_input(INPUT_POST, 'idGenero',  FILTER_SANITIZE_SPECIAL_CHARS);
        $direccion = filter_input(INPUT_POST, 'direccion', FILTER_SANITIZE_SPECIAL_CHARS);
        $duracion  = filter_input(INPUT_POST, 'duracion',  FILTER_SANITIZE_SPECIAL_CHARS);
        $argumento = filter_input(INPUT_POST, 'argumento', FILTER_SANITIZE_SPECIAL_CHARS);
        $anio      = filter_input(INPUT_POST, 'anio',      FILTER_SANITIZE_SPECIAL_CHARS);
 
        $errores      = [];
        $anioActual   = (int) date('Y');
 
        // ---- Validar título -------------------------------------------------
        $titulo = trim($titulo ?? '');
        if ($titulo === '') {
            $errores[] = 'El título es obligatorio.';
        } elseif (mb_strlen($titulo) > 60) {
            $errores[] = 'El título no puede superar los 60 caracteres.';
        }
 
        // ---- Validar dirección ----------------------------------------------
        $direccion = trim($direccion ?? '');
        if ($direccion === '') {
            $errores[] = 'La dirección es obligatoria.';
        } elseif (mb_strlen($direccion) > 100) {
            $errores[] = 'La dirección no puede superar los 100 caracteres.';
        }
 
        // ---- Validar argumento ----------------------------------------------
        $argumento = trim($argumento ?? '');
        if ($argumento === '') {
            $errores[] = 'El argumento es obligatorio.';
        }
 
        // ---- Validar duración -----------------------------------------------
        $duracion = trim($duracion ?? '');
        if ($duracion === '' || !ctype_digit($duracion)) {
            $errores[] = 'La duración debe ser un número entero positivo.';
            $duracion  = '';
        } else {
            $duracionInt = (int) $duracion;
            if ($duracionInt <= 0 || $duracionInt > 500) {
                $errores[] = 'La duración debe ser un número positivo mayor que cero y menor o igual a 500.';
            } else {
                $duracion = $duracionInt;
            }
        }
 
        // ---- Validar año ----------------------------------------------------
        $anio = trim($anio ?? '');
        if ($anio === '' || !ctype_digit($anio)) {
            $errores[] = 'El año debe ser un número entero.';
            $anio      = '';
        } else {
            $anioInt = (int) $anio;
            if ($anioInt < 1965 || $anioInt > $anioActual) {
                $errores[] = "El año debe estar entre 1965 y el año actual.";
            } else {
                $anio = $anioInt;
            }
        }
 
        // ---- Validar género -------------------------------------------------
        $idGenero = trim($idGenero ?? '');
        if ($idGenero === '' || !ctype_digit($idGenero)) {
            $errores[] = 'El género es obligatorio y debe ser válido.';
            $idGenero  = null;
        } else {
            $idGeneroInt  = (int) $idGenero;
            $existeGenero = Generos::existe($pdo, $idGeneroInt);
            if ($existeGenero !== 1) {
                $errores[] = 'El género proporcionado no existe.';
                $idGenero  = null;
            } else {
                $idGenero = $idGeneroInt;
            }
        }
 
        // ---- Si hay errores, volver al formulario ---------------------------
        if (!empty($errores)) {
            $generos     = [];
            $errorModelo = false;
 
            $resultadoGeneros = Generos::listar($pdo);
            if ($resultadoGeneros instanceof DBResult) {
                $errorModelo = true;
            } else {
                $generos = $resultadoGeneros;
            }
 
            $smarty->assign('generos',     $generos);
            $smarty->assign('errorModelo', $errorModelo);
            $smarty->assign('errores',     $errores);
            $smarty->assign('titulo',      $titulo);
            $smarty->assign('idGenero',    $idGenero);
            $smarty->assign('direccion',   $direccion);
            $smarty->assign('duracion',    $duracion);
            $smarty->assign('argumento',   $argumento);
            $smarty->assign('anio',        $anio);
 
            $smarty->display('form_nueva_pelicula.tpl');
            return;
        }
 
        // ---- Guardar en BD a través del modelo ------------------------------
        $pelicula = new Pelicula(
            null,
            $titulo,
            $idGenero,
            $direccion,
            (int) $duracion,
            $argumento,
            (int) $anio
        );
 
        $resultado = $pelicula->guardar($pdo);
 
        if (is_int($resultado) && $resultado > 0) {
            $smarty->assign('exito',   true);
            $smarty->assign('idNueva', $pelicula->getId());
        } else {
            $smarty->assign('exito',   false);
        }
 
        $smarty->display('resultado_nueva_pelicula.tpl');
    }


    /**
     * Muestra el formulario de confirmación para borrar una película.
     *
     * Verifica que el id recibido por POST es válido y que la película existe.
     *
     * @param PDO $pdo Conexión activa a la base de datos.
     * @param Smarty $smarty Instancia de Smarty para renderizar la plantilla.
     * @return void
     */
    public static function borrarPeliculaForm(PDO $pdo, Smarty $smarty): void {
 
        $id = filter_input(INPUT_POST, 'id', FILTER_SANITIZE_SPECIAL_CHARS);
        $id = trim($id ?? '');
 
        // Validar que el id es numérico
        if ($id === '' || !ctype_digit($id)) {
            $smarty->assign('errorMensaje', 'El identificador de la película no es válido.');
            $smarty->display('error_accion.tpl');
            return;
        }
 
        $idInt = (int) $id;
 
        // Verificar que la película existe
        $existe = Peliculas::existe($pdo, $idInt);
        if ($existe !== 1) {
            $smarty->assign('errorMensaje', "No se ha encontrado la película con id {$idInt}.");
            $smarty->assign('errorTitulo', 'Error al borrar la película');
            $smarty->display('error_accion.tpl');
            return;
        }
 
        // Rescatar los datos de la película para mostrarlos en el formulario
        $pelicula = Pelicula::rescatar($pdo, $idInt);
        if ($pelicula instanceof DBResult) {
            $smarty->assign('errorMensaje', 'No se pudieron obtener los datos de la película.');
            $smarty->display('error_accion.tpl');
            return;
        }
 
        $smarty->assign('pelicula', $pelicula);
        $smarty->display('form_borrar_pelicula.tpl');
    }
 

    /**
     * Ejecuta el borrado definitivo de una película tras la confirmación del usuario.
     *
     * Verifica que el checkbox de confirmación está marcado y que la película
     * sigue existiendo antes de proceder al borrado.
     *
     * @param PDO $pdo Conexión activa a la base de datos.
     * @param Smarty $smarty Instancia de Smarty para renderizar la plantilla.
     * @return void
     */
     public static function borrarPeliculaConfirmacion(PDO $pdo, Smarty $smarty): void {
 
        $id          = filter_input(INPUT_POST, 'id',          FILTER_SANITIZE_SPECIAL_CHARS);
        $confirmado  = filter_input(INPUT_POST, 'confirmacion', FILTER_SANITIZE_SPECIAL_CHARS);
 
        $id = trim($id ?? '');
 
        // Validar que el id es numérico
        if ($id === '' || !ctype_digit($id)) {
            $smarty->assign('errorMensaje', 'El identificador de la película no es válido.');
            $smarty->display('error_accion.tpl');
            return;
        }
 
        $idInt = (int) $id;
 
        // Verificar que el checkbox de confirmación está marcado
        if ($confirmado === null || $confirmado !== 'si') {
            $smarty->assign('errorMensaje', 'Debes marcar la casilla de confirmación para borrar la película.');
            $smarty->display('error_accion.tpl');
            return;
        }
 
        // Verificar que la película sigue existiendo
        $existe = Peliculas::existe($pdo, $idInt);
        if ($existe !== 1) {
            $smarty->assign('errorMensaje', "No se ha encontrado la película con id {$idInt}.");
            $smarty->assign('errorTitulo', 'Error al borrar la película');
            $smarty->display('error_accion.tpl');
            return;
        }
 
        // Borrar a través del modelo
        $resultado = Pelicula::borrar($pdo, $idInt);
 
        if (is_int($resultado) && $resultado > 0) {
            $smarty->assign('exito',   true);
            $smarty->assign('idBorrada', $idInt);
        } else {
            $smarty->assign('exito',   false);
        }
 
        $smarty->display('resultado_borrar_pelicula.tpl');
    }


    /**
     * Muestra un mensaje de error cuando la acción no está permitida.
     *
     * Se invoca cuando el método HTTP no es el esperado para una acción determinada.
     *
     * @param Smarty $smarty  Instancia de Smarty para renderizar la plantilla.
     * @param string $mensaje Mensaje de error personalizado (opcional).
     * @return void
     */
    public static function errorAccion(Smarty $smarty, string $mensaje = ''): void {
        $smarty->assign('errorMensaje', $mensaje !== '' ? $mensaje : 'Acción no permitida o método HTTP incorrecto.');
        $smarty->display('error_accion.tpl');
    }
 




}