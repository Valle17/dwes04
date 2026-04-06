<?php
namespace VRF04\modelo;

use PDO;
use PDOException;
use VRF04\modelo\Pelicula;
use VRF04\servicios\DBResult;

/**
 * Clase que encapsula operaciones sobre el conjunto completo de películas.
 *
 * Implementa IListableVRF para operaciones de listado y consulta.
 *
 * @author Valle Ruiz
 */
class Peliculas implements IListableVRF{
    public static function listar (PDO $pdo): DBResult|array {
        try{
            $query = 'SELECT id, titulo, genero, direccion, duracion, argumento, anio FROM peliculas';
            $stmt = $pdo -> prepare($query);
            $stmt->execute();

            $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if(empty($results)){
                return DBResult::XYZ_DB_EMPTYRESULT;
            }

            $peliculas = [];
            foreach($results as $fila){
                $peliculas[] = new Pelicula(
                    (int) $fila['id'],
                    $fila['titulo'],
                    $fila['genero'] !== null ? (int) $fila['genero'] : null,
                    $fila['direccion'],
                    (int) $fila['duracion'],
                    $fila['argumento'],
                    (int) $fila['anio']
                );
            }
            return $peliculas;

        } catch (PDOException $e){
            return DBResult::XYZ_DB_EXCEPTION;
        }
    }

    public static function existe(PDO $pdo, int $id): DBResult|int{
        try{
            $query = 'SELECT COUNT(*) FROM peliculas WHERE id = :id';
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