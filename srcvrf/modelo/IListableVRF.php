<?php
namespace VRF04\modelo;

use  PDO;
use VRF04\servicios\DBResult;

/**
 * Interfaz para colecciones de entidades que pueden listarse y consultarse.
 *
 *
 * @author Valle Ruiz
 */
interface IListableVRF{

    /**
     * Retorna un array de instancias con todos los registros de la tabla.
     *
     * @param PDO $pdo Conexión activa a la base de datos.
     * @return DBResult|array Array de instancias, o DBResult en caso de error o tabla vacía.
     */
    public static function listar (PDO $pdo): DBResult|array; 

    /**
     * Comprueba si existe un registro con el id indicado.
     *
     * @param PDO $pdo Conexión activa a la base de datos.
     * @param int $id  Clave primaria a comprobar.
     * @return DBResult|int 1 si existe, 0 si no existe, DBResult en caso de error.
     */
    public static function existe(PDO $pdo, int $id): DBResult|int;
}