# dwes04 — Aplicación MVC con PHP, Smarty y PDO

Tarea 04 del módulo **Desarrollo Web en Entorno Servidor (DWES)**.

Aplicación web PHP que sigue el patrón **MVC sencillo** (sin framework) para gestionar un catálogo de películas. Utiliza **Smarty** como motor de plantillas y **PDO** para el acceso a la base de datos.

---

## Tecnologías

- PHP 8.x
- MySQL / MariaDB
- Smarty 4.4.1
- Composer (autoloading PSR-4)
- XAMPP (entorno de desarrollo)

---

## Estructura del proyecto

```
dwes04/
├── index.php                        # Enrutador principal
├── config_bd.php                    # Configuración de conexión a la BD
├── composer.json
├── srcvrf/
│   ├── modelo/
│   │   ├── EntidadIdentificableVRF.php  # Clase abstracta base
│   │   ├── IGuardableVRF.php            # Interfaz: guardar/rescatar/borrar
│   │   ├── IListableVRF.php             # Interfaz: listar/existe
│   │   ├── Genero.php                   # Entidad género
│   │   ├── Generos.php                  # Colección de géneros
│   │   ├── Pelicula.php                 # Entidad película
│   │   └── Peliculas.php                # Colección de películas
│   ├── controlador/
│   │   └── Controladores.php            # Clase controladora principal
│   └── servicios/
│       └── DBResult.php                 # Enum de resultados de BD
├── plantillasvrf/
│   ├── listado_peliculas.tpl
│   ├── form_nueva_pelicula.tpl
│   ├── resultado_nueva_pelicula.tpl
│   ├── form_borrar_pelicula.tpl
│   ├── resultado_borrar_pelicula.tpl
│   └── error_accion.tpl
└── tmp/
    ├── compiled_templates/
    └── smarty_cache/
```

---

## Instalación

### 1. Requisitos previos
- XAMPP con PHP 8.x y MySQL/MariaDB
- Composer instalado

### 2. Clonar el repositorio
```bash
git clone <url-del-repositorio>
cd dwes04
```

### 3. Instalar dependencias
```bash
composer install
```

### 4. Crear la base de datos

Ejecuta el siguiente SQL en phpMyAdmin o desde la línea de comandos:

```sql
CREATE DATABASE IF NOT EXISTS dwes04 CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;

USE dwes04;

CREATE TABLE IF NOT EXISTS `generos` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `nombre` VARCHAR(45) NOT NULL,
  `descripcion` TINYTEXT NULL,
  PRIMARY KEY (`id`)
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS `peliculas` (
  `id` BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `titulo` VARCHAR(60) NOT NULL,
  `genero` INT,
  `direccion` VARCHAR(100) NOT NULL,
  `duracion` INT NOT NULL CHECK (duracion > 0 AND duracion < 500),
  `argumento` TINYTEXT NOT NULL,
  `anio` INT NOT NULL CHECK (anio > 1900),
  INDEX `fk_peliculas_generos1_idx` (`genero` ASC),
  CONSTRAINT `fk_peliculas_generos1`
    FOREIGN KEY (`genero`) REFERENCES `generos` (`id`)
    ON DELETE SET NULL ON UPDATE SET NULL
) ENGINE = InnoDB;
```

### 5. Configurar la conexión a la BD

Edita `config_bd.php` con tus credenciales:

```php
define('DB_HOST',    '127.0.0.1');
define('DB_PORT',    '3307');      // Cambia al puerto de tu MySQL
define('DB_NAME',    'dwes04');
define('DB_USER',    'root');
define('DB_PASS',    'tu_contraseña');
define('DB_CHARSET', 'utf8mb4');
```

### 6. Acceder a la aplicación

```
http://localhost/dwes04/index.php
```

---

## Funcionalidades

### Listado de películas
- Muestra todas las películas con sus datos (incluido id y género).
- Permite ordenar por **Título**, **Año** o **Duración** de forma ascendente o descendente.
- La ordenación se guarda en sesión y se mantiene entre visitas.

### Añadir película
- Accesible desde el enlace del listado.
- Ruta: `?accion=nueva_pelicula_form_VRF`
- Validaciones en servidor: campos obligatorios, año entre 1965 y el año actual, duración entre 1 y 500, género existente en BD, longitud máxima de campos de texto.
- En caso de error se muestran los mensajes y se conservan los datos introducidos.

### Borrar película
- Botón Borrar en cada fila del listado.
- Muestra un formulario de confirmación con los datos de la película.
- Requiere marcar un checkbox de confirmación para proceder al borrado.
- Detecta si la película ya no existe en el momento del borrado.

---

## Patrón MVC

| Componente | Responsabilidad |
|-----------|----------------|
| **Modelo** | Acceso a la BD mediante PDO con consultas preparadas y try-catch. Nunca muestra salida. |
| **Controlador** | Valida y sanea datos GET/POST, llama al modelo y pasa datos a las plantillas. Nunca hace consultas SQL. |
| **Vista** | Plantillas Smarty (`.tpl`). Toda la salida HTML se genera aquí. |

---

## Autoloading PSR-4

```json
"autoload": {
    "psr-4": {
        "VRF04\\": "srcvrf/"
    }
}
```

Namespace `VRF04\modelo` → directorio `srcvrf/modelo/`  
Namespace `VRF04\controlador` → directorio `srcvrf/controlador/`  
Namespace `VRF04\servicios` → directorio `srcvrf/servicios/`

---

## Autor

**Valle17**  
Módulo: Desarrollo Web en Entorno Servidor  
Curso: 2025/2026
