<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nueva película</title>
</head>
<body>
{if isset($errores) && $errores|@count > 0}
    <h2>Error en los datos facilitados</h2>
    <h3>Lista de errores producidos</h3>
    <ul>
        {foreach $errores as $error}
            <li>{$error}</li>
        {/foreach}
    </ul>
    <a href="index.php?accion=nueva_pelicula_form_VRF">Volver</a>
{/if}

<div style="text-align:right; background:#AE46E3; padding:10px;">
    Autor: María del Valle Ruiz Florido.
</div>

<h1>Crear nueva película</h1>


<form method="POST" action="index.php?accion=nueva_pelicula_guardar_VRF">

    <p>
        <label>Título de la película:
            <input type="text" name="titulo" value="{$titulo|default:''}">
        </label>
    </p>

    <p>
        <label>Dirección de la película:
            <input type="text" name="direccion" value="{$direccion|default:''}">
        </label>
    </p>

    <p>
        <label>Año de la película:
            <select name="anio">
                <option value="">--Seleccione--</option>
                <option value="1800" {if isset($anio) && $anio == 1800}selected{/if}>1800 (fuera de rango)</option>
                {for $a=1901 to 2030}
                    <option value="{$a}" {if isset($anio) && $anio == $a}selected{/if}>{$a}</option>
                {/for}
            </select>
        </label>
    </p>

    <p>
        <label>Género de la película:</label>
        <fieldset>
            <legend>Género de la película:</legend>
            <label>
                <input type="radio" name="idGenero" value="9999" {if isset($idGenero) && $idGenero == 9999}checked{/if}>
                Genero no existente (9999)
            </label><br>
            {foreach $generos as $genero}
            <label>
                <input type="radio" name="idGenero" value="{$genero->getId()}" {if isset($idGenero) && $idGenero == $genero->getId()}checked{/if}>
                {$genero->getNombre()|escape}
            </label><br>
            {/foreach}
        </fieldset>
    </p>

    <p>
        <label>Duración de la película (minutos):
            <input type="text" name="duracion" value="{$duracion|default:''}">
        </label>
    </p>

    <p>
        <label>Argumento de la película:
            <textarea name="argumento">{$argumento|default:''}</textarea>
        </label>
    </p>

    <button type="submit">Crear nueva película</button>

</form>

</body>
</html>