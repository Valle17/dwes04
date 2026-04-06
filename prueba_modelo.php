<?php
/**
 * Script de prueba del modelo accesible via (http://localhost/dwes04/prueba_modelo.php)
 * Verifica todas las operaciones del modelo se realizan adecuadamente en la BD y que los métodos set y get funcionan como se esperan.
 */

require_once __DIR__.'/vendor/autoload.php';

use VRF04\modelo\Genero;
use VRF04\modelo\Generos;
use VRF04\modelo\Pelicula;
use VRF04\modelo\Peliculas;
use VRF04\servicios\DBResult;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prueba Modelo</title>
</head>
<body>
    <h1>PRUEBA DEL MODELO</h1> 
    
    <?php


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

    // ----------------------------------------------
    // Clase Genero --> Getters y Setters
    // ----------------------------------------------
    echo '<h2>1. Getters y Setters de la clase Genero</h2>';

    $gen = new Genero();
    $gen->setNombre('Terror');
    if($gen->getNombre() === 'Terror'){
        echo 'setNombre() funciona';
    } else {
        echo 'setNombre() NO funciona';
    }

    $gen = new Genero(null, 'Romance');
    if ($gen->getId() === null) {
    echo "<p> getId() devuelve null antes de persistir.</p>";
    } else {
        echo "<p> getId() debería ser null antes de persistir.</p>";
    }
    if ($gen->getNombre() === 'Romance') {
        echo "<p>getNombre() correcto.</p>";
    } else {
        echo "<p>getNombre() no devuelve el valor esperado.</p>";
    }

    // ----------------------------------------------
    // Clase Peliculas --> Getters y Setters
    // ----------------------------------------------
    echo "<h2>2. Getters y Setters — Pelicula</h2>";
 
    $p = new Pelicula();
    $p->setTitulo('El Rey León');
    $p->setIdGenero(1);
    $p->setDireccion('Roger Allers');
    $p->setDuracion(89);
    $p->setArgumento('Simba deberá enfrentarse a su tío para recuperar el trono de Rey de la Selva');
    $p->setAnio(1994);

    if ($p->getId() === null) {
    echo "<p> getId() devuelve null.</p>";
    } else {
        echo "<p> getId() debería ser null</p>";
    }
    if ($p->getTitulo() === 'El Rey León') {
        echo "<p> getTitulo() correcto.</p>";
    } else {
        echo "<p>getTitulo() incorrecto.</p>";
    }
    if ($p->getIdGenero() === 1) {
        echo "<p>getIdGenero() correcto (int FK).</p>";
    } else {
        echo "<p>getIdGenero() incorrecto.</p>";
    }
    if ($p->getDireccion() === 'Roger Allers') {
        echo "<p>getDireccion() correcto.</p>";
    } else {
        echo "<p>getDireccion() incorrecto.</p>";
    }
    if ($p->getDuracion() === 89) {
        echo "<p> getDuracion() correcto.</p>";
    } else {
        echo "<p> getDuracion() incorrecto.</p>";
    }
    if ($p->getArgumento() === 'La historia de la familia Corleone.') {
        echo "<p> getArgumento() correcto.</p>";
    } else {
        echo "<p> getArgumento() incorrecto.</p>";
    }
    if ($p->getAnio() === 1994) {
        echo "<p> getAnio() correcto.</p>";
    } else {
        echo "<p> getAnio() incorrecto.</p>";
    }


    // ----------------------------------------------
    // VERIFICACION DE METODOS
    // ----------------------------------------------
    echo '<h2>3. Clase Generos - Método Listar()</h2>';

    $listaGeneros = Generos::listar($pdo);

    if($listaGeneros instanceof DBResult){
        echo '<p>Generos::listar() devolvió DBResult</p>';
    } elseif  (is_array($listaGeneros)){
        echo '<p> Generos::listra() devolvió un array con ' . count($listaGeneros) . ' elementos</p>';
        foreach($listaGeneros as $genero){
            if ($gen instanceof Genero) {
                echo '<p>' . $genero->getId() . '--' . $genero->getNombre() . '</p>';
            } else {
                echo '<p>El array contiene elementos que NO son instancias de Genero.</p>';
            }
        }
    } else {
        echo '<p>Generos::listar() devolvió un tipo inesperado.</p>';
    }


    // ****************************************************
    echo '<h2>4. Clase Generos - Método Existe()</h2>';

    //Comprobamos si devuelve lo correcto cuando buscamos si existe el género Animación (id=1)
    $existeAnimacion = Generos::existe($pdo, 1);
    if ($existeAnimacion === 1 || $existeAnimacion === 0){
        echo '<p>Generos::existe() devuelve int 1 ó 0 correctamente.</p>';
    } else {
        echo '<p>Generos::existe() no devuelve el valor esperado</p>';
    }
    //Comprobamos si devuelve lo correcto cuando buscamos si existe un género que no existe en la BD
    $existeAnime = Generos::existe($pdo, 10);
    if ($existeAnime === 0){
        echo '<p>Devuelve 0 porque este genero no existe en la BD</p>';
    } else {
        echo '<p>Debería devolver 0 porque este id no existe</p>';
    }


    // ****************************************************
    echo '<h2>5. Clase Pelicula - Método guardar() - INSERT</h2>';
        
    $newPelicula = new Pelicula();
    $newPelicula->setTitulo('Prueba titulo peli nueva');
    $newPelicula->setIdGenero(null);
    $newPelicula->setDireccion('Director X');
    $newPelicula->setDuracion(60);
    $newPelicula->setArgumento('Argumento de prueba');
    $newPelicula->setAnio(2026);

    $peliInsert = $newPelicula->guardar($pdo);
    if (is_int($peliInsert) && $peliInsert > 0 ){
        echo '<p>INSERT correcto. Filas afectadas: ' . $peliInsert . '</p>';
        if ($newPelicula->getId() !== null){
            echo '<p>getId ya no es null trans INSERT. Id autogenerado:' . $newPelicula->getId() . '</p>';
        } else {
            echo '<p>getId() sigue siendo NUll</p>';
        }
    } elseif ($peliInsert instanceof DBResult){
        echo '<p>guardar() INSERT devolvió DBResult: ' . $peliInsert->name . '</p>';
    }

    $idInsertado = $newPelicula->getId();


    // ****************************************************
    echo '<h2>6. Clase Pelicula - Método rescatar()</h2>';
    if($idInsertado !== null){
        $peliRescatada = Pelicula::rescatar($pdo, $idInsertado);

        if($peliRescatada instanceof Pelicula){
            echo '<p> rescatar '. $idInsertado .  ' devolvió una instancia de Pelicula</p>';
        } elseif ($peliRescatada instanceof DBResult){
            echo '<p>rescatar() devolvió DBResult</p>';
        }
    } else {
        echo '<p>rescatar() falló</p>';
    }

    // ****************************************************
    echo '<h2>7. Clase Pelicula - Método guardar() - UPDATE</h2>';
    if($idInsertado !== null){
        $newPelicula-> setTitulo('Titulo de prueba para guardar() UPDATE');
        $newPelicula->setArgumento('Argumento actualizado de prueba.');

        $resultadoUpdate = $newPelicula->guardar($pdo);
        if (is_int($resultadoUpdate) && $resultadoUpdate > 0 ){
            echo '<p>UPDATE correcto. El id no ha cambiado</p>';
        } elseif ($resultadoUpdate instanceof DBResult){
            echo '<p>UPDATE devolvió DBResult</p>';
        }

        $peliActualizada = Pelicula::rescatar($pdo, $idInsertado);
        if($peliActualizada instanceof Pelicula){
            echo '<p>getTitulo() tras el UPDATE' . $peliActualizada->getTitulo() .  '</p>';
            if(str_contains($peliActualizada->getTitulo(), 'UPDATE')){
                echo '<p>Titlo actualizado se recupera correctamente</p>';
            } else {
                echo '<p>Titulo no actualizado</p>';
            }
        }

    } else {
        echo '<p>Se omite UPDATE porque el INSERT anterior falló.</p>';
    }

    // ****************************************************
    echo '<h2>8. Clase Peliculas - Método listar() </h2>';
    $resultadoListar = Peliculas::listar($pdo);

    if($resultadoListar instanceof DBResult){
        echo '<p>Peliculas::listar() devolvió DBResult</p>';
    } elseif(is_array($resultadoListar)){
        echo '<p>Peliculas::listar() devuelve array</p>';
        foreach ($resultadoListar as $peli){
            if($peli instanceof Pelicula){
                echo '<p> id= ' . $peli->getId() . ' titulo= ' . $peli->getTitulo() . '</p>';
            } else {
                echo '<p>Array con elementos que no son instancias de Pelicula</p>';
            }
        }
    } else {
        echo '<p>Peliculas::listar() falló</p>';
    }
    // ****************************************************
    echo '<h2>9. Clase Peliculas - Método existe() </h2>';
    if($idInsertado !== null){
        $existePeli = Peliculas::existe($pdo, $idInsertado);
        if($existePeli === 1){
            echo '<p>devuelve 1 para pelicula existente</p>';
        } else{
            echo '<p>Debería devolver 1</p>';
        }
    }

    $noExistePeli = Peliculas::existe($pdo, 100);
    if($noExistePeli === 0){
            echo '<p>devuelve 0 para pelicula NO existente</p>';
        } else{
            echo '<p>Debería devolver 0</p>';
        }

    
    // ****************************************************
    echo '<h2>10. Clase Pelicula - Método borrar() </h2>';
    if($idInsertado !== null){
        $resultadoBorrar = Pelicula::borrar($pdo, $idInsertado);
        if (is_int($resultadoBorrar) && $resultadoBorrar > 0){
            echo '<p>Película con id= ' . $idInsertado .  ' borrada correctamente.</p>';

            $despuesDeBorrar = Peliculas::existe($pdo, $idInsertado);
            if($despuesDeBorrar === 0){
                echo '<p>Peliculas::existe() devuelve 0 tras el borrado.</p>';
            } else {
                echo '<p> La película aún aparece como existente tras borrarla.</p>';
            }

        } elseif ($resultadoBorrar instanceof DBResult){
            echo '<p>borrar() devolvió DBResult</p>';
        }

        $resultadoBorrarFalso = Pelicula::borrar($pdo, 215);
        if($resultadoBorrarFalso === DBResult::XYZ_DB_OPNOTFULFILLED) {
            echo '<p>Devuelve XYZ_DB_OPNOTFULFILLED al borrar id inexistente</p>';
        } else {
            echo '<p>Deberia devolver XYZ_DB_OPNOTFULFILLED</p>';
        }

    } else {
        echo '<p> Borrar() falló</p>';
    }

    ?>

</body>
</html>


