<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Borrar película — Resultado</title>
</head>
<body>

<div style="text-align:right; background:#AE46E3; padding:10px;">
    Autor: María del Valle Ruiz Florido.
</div>
{if $exito}
    <h2>Película borrada correctamente</h2>
    <h3>Resultado de la operación</h3>
    <ul>
        <li>La película se ha borrado con éxito.</li>
    </ul>
{else}
    <h2>Error al borrar la película</h2>
    <h3>Lista de errores producidos</h3>
    <ul>
        <li>No se ha borrado ninguna fila, la película no existía (posiblemente ha sido borrada antes).</li>
    </ul>
{/if}

<a href="index.php">Volver</a>

</body>
</html>