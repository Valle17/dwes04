<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de películas</title>
</head>
<body>

<div style="text-align:right; background:#AE46E3; padding:10px;">
    Autor: María del Valle Ruiz Florido.
</div>

<h1>Lista de películas</h1>

{if $errorModelo}
    <p style="color:red;">No se pudieron obtener las películas de la base de datos.</p>
{/if}

{if $errorOrden}
    <p style="color:red;">Los datos de ordenación recibidos no son válidos. Se muestra el listado sin ordenar.</p>
{/if}
<a href="index.php?accion=nueva_pelicula_form_VRF">Ir a formulario para añadir nueva película</a>
<form method="POST" action="index.php">
    <label for="columna">Ordenar por:</label>
    <select name="columna" id="columna">
        <option value="titulo">Título</option>
        <option value="anio">Año</option>
        <option value="duracion">Duración</option>
    </select>

    <select name="orden">
        <option value="">--Seleccione--</option>
        <option value="ASC">Ascendente</option>
        <option value="DESC">Descendente</option>
    </select>

    <button type="submit">Ordenar</button>
</form>

<table border="1">
    <thead>
        <tr>
            <th>Id</th>
            <th>Título</th>
            <th>Año</th>
            <th>Género</th>
            <th>Dirección</th>
            <th>Duración</th>
            <th>Argumento</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        {foreach $peliculas as $pelicula}
        <tr>
            <td>{$pelicula->getId()}</td>
            <td>{$pelicula->getTitulo()}</td>
            <td>{$pelicula->getAnio()}</td>
            <td>
                {if $pelicula->getIdGenero() !== null && isset($mapaGeneros[$pelicula->getIdGenero()])}
                    {$mapaGeneros[$pelicula->getIdGenero()]} ({$pelicula->getIdGenero()})
                {else}
                    —
                {/if}
            </td>
            <td>{$pelicula->getDireccion()}</td>
            <td>{$pelicula->getDuracion()}</td>
            <td>{$pelicula->getArgumento()}</td>
            <td>
                 <button>Editar</button>
                 <form method="POST" action="index.php?accion=borrar_pelicula_form_VRF" style="display:inline;">
                    <input type="hidden" name="id" value="{$pelicula->getId()}">
                    <button type="submit">Borrar</button>
                </form>
            </td>
        </tr>
        {/foreach}
    </tbody>
</table>

</body>
</html>
