<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Borrar película — Confirmación</title>
</head>
<body>

<div style="text-align:right; background:#AE46E3; padding:10px;">
    Autor: María del Valle Ruiz Florido.
</div>

<h4>Confirmar borrado de película</h4>

<table border="1">
    <tr><th>Id</th><td>{$pelicula->getId()}</td></tr>
    <tr><th>Título</th><td>{$pelicula->getTitulo()|escape}</td></tr>
    <tr><th>Dirección</th><td>{$pelicula->getDireccion()|escape}</td></tr>
    <tr><th>Año</th><td>{$pelicula->getAnio()}</td></tr>
    <tr><th>Duración</th><td>{$pelicula->getDuracion()}</td></tr>
    <tr><th>Argumento</th><td>{$pelicula->getArgumento()|escape}</td></tr>
</table>

<form method="POST" action="index.php?accion=borrar_pelicula_confirmacion_VRF">

    {* El id se envía como campo oculto *}
    <input type="hidden" name="id" value="{$pelicula->getId()}">

    <p>
        <label>
            <input type="checkbox" name="confirmacion" value="si"> Marca la casilla para confirmar el borrado
        </label>
    </p>

    <button type="submit">Confirmar borrado</button>

</form>

</body>
</html>
