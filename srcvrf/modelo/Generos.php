<?php
namespace VRF04\modelo;

use PDO;
use PDOException;
use VRF04\servicios\DBResult;


/**
 * Clase que encapsula operaciones sobre el conjunto completo de géneros.
 *
 * Implementa IListableVRF para operaciones de listado y consulta.
 *
 * @author Valle Ruiz
 */

class Generos implements IListableVRF {

    /**
     * Retorna un array de instancias Genero con todos los géneros de la base de datos.
     *
     * @param PDO $pdo Conexión activa a la base de datos.
     * @return DBResult|array Array de objetos Genero, o DBResult en caso de error o tabla vacía.
     */
    public static function listar (PDO $pdo): DBResult|array {
        try{
            $query = 'SELECT id, nombre FROM generos';
            $stmt = $pdo -> prepare($query);
            $stmt->execute();

            $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if(empty($results)){
                return DBResult::XYZ_DB_EMPTYRESULT;
            }

            $generos = [];
            foreach($results as $fila){
                $generos[] = new Genero((int) $fila['id'], $fila['nombre']);
            }
            return $generos;

        } catch (PDOException $e){
            return DBResult::XYZ_DB_EXCEPTION;
        }
    }


    /**
     * Comprueba si existe un género con el id indicado.
     *
     * @param PDO $pdo Conexión activa a la base de datos.
     * @param int $id  Clave primaria a comprobar.
     * @return DBResult|int 1 si existe, 0 si no existe, DBResult en caso de error.
     */
    public static function existe(PDO $pdo, int $id): DBResult|int{
        try{
            $query = 'SELECT COUNT(*) FROM generos WHERE id = :id';
            $stmt = $pdo->prepare($query);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            $count = (int) $stmt->fetchColumn();

            return ($count > 0) ? 1: 0;

        } catch (PDOException $e){
            return DBResult::XYZ_DB_EXCEPTION;
        }
    }
}