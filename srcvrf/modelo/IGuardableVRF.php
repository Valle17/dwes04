<?php
namespace VRF04\modelo;

use PDO;
use VRF04\servicios\DBResult;

/**
 * Interfaz para entidades que pueden guardarse, rescatarse y borrarse individualmente.
 * 
 * @autor  Valle Ruiz
 */
interface IGuardableVRF{
    /**
    * Guarda (INSERT) o actualiza (UPDATE) la entidad en la base de datos.
    *
    * @param PDO $pdo Conexión activa a la base de datos.
    * @return DBResult|int Número de filas afectadas, o DBResult en caso de error.
    */
    public function guardar(PDO $pdo): DBResult|int;
    

    /**
     * Recupera el registro con el id indicado y retorna una instancia de la entidad.
     *
     * @param PDO $pdo Conexión activa a la base de datos.
     * @param int $id  Clave primaria del registro a recuperar.
     * @return DBResult|EntidadIdentificableVRF Instancia con los datos, o DBResult en caso de error.
     */
    public static function rescatar(PDO $pdo, int $id): DBResult|EntidadIdentificableVRF;

    /**
     * Borra de la base de datos el registro con el id indicado.
     *
     * @param PDO $pdo Conexión activa a la base de datos.
     * @param int $id  Clave primaria del registro a borrar.
     * @return DBResult|int Número de filas afectadas, o DBResult en caso de error.
     */
    public static function borrar(PDO $pdo, int $id): DBResult|int; 
}

