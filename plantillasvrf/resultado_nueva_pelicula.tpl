<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nueva película — Resultado</title>
</head>
<body>

<h1>Crear nueva película</h1>

{if $exito}
    <p style="color:green;">Película creada correctamente con id: <strong>{$idNueva}</strong>.</p>
{else}
    <p style="color:red;">No se pudo guardar la película en la base de datos.</p>
{/if}

<a href="index.php">Volver al listado</a>

</body>
</html>
