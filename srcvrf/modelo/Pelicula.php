<?php
namespace VRF04\modelo;

use PDO;
use PDOException;
use VRF04\modelo\EntidadIdentificableVRF;
use VRF04\modelo\IGuardableVRF;
use VRF04\servicios\DBResult;


/**
 * Entidad que encapsula la información de una película.
 *
 * Hereda $id de EntidadIdentificableVRF e implementa IGuardableVRF.
 * Tabla asociada: peliculas (id, titulo, genero, direccion, duracion, argumento, anio).
 *
 * @author Valle Ruiz
 */

class Pelicula extends EntidadIdentificableVRF implements IGuardableVRF {
    
    //Atributos privados de la tabla PELICULAS. Valor por defecto: null
    private ?string $titulo = null;
    private ?int $idGenero = null;
    private ?string $direccion = null;
    private ?int $duracion = null;
    private ?string $argumento = null;
    private ?int $anio = null;

    //Metodo getId y setId ya existen en la clase padre

    //Métodos públicos tipo get para obtener el valor del resto de datos.
    public function getTitulo() :?string {
        return $this->titulo;
    }

    public function getIdGenero() :?int {
        return $this->idGenero;
    }

    public function getDireccion() :?string {
        return $this->direccion;
    }

    public function getDuracion() :?int {
        return $this->duracion;
    }

    public function getArgumento() : ?string{
        return $this->argumento;
    }

    public function getAnio() :?int {
        return $this->anio;
    }


    //Métodos públicos tipo set para establecer el resto de datos.
    public function setTitulo(?string $titulo):void {
        $this->titulo = $titulo;
    }

    public function setIdGenero(?int $idGenero):void {
        $this->idGenero = $idGenero;
    }

    public function setDireccion(?string $direccion):void {
        $this->direccion = $direccion;
    }
    
    public function setDuracion(?int $duracion):void {
        $this->duracion = $duracion;
    }

    public function setArgumento(?string $argumento):void {
        $this->argumento = $argumento;
    }

    public function setAnio(?int $anio):void {
        $this->anio = $anio;
    }

    
    /**
     * Guarda o actualiza la película en la base de datos.
     *
     * Si id es null realiza un INSERT y asigna el id autogenerado al atributo.
     * Si id no es null realiza un UPDATE del registro existente.
     *
     * @param PDO $pdo Conexión activa a la base de datos.
     * @return DBResult|int Número de filas afectadas, o DBResult en caso de error.
     */
    
    public function guardar(PDO $pdo): DBResult|int {
        try{
            //Si id es null = nueva pelicula --> Guardar por primera vez y establecer valor id
            if($this->id === null){
                $query = 'INSERT INTO peliculas (titulo, genero, direccion, duracion, argumento, anio) VALUES (:titulo, :genero, :direccion, :duracion, :argumento, :anio)';
                $stmt = $pdo->prepare($query);

                $stmt->bindValue(':titulo', $this->titulo, PDO::PARAM_STR);
                $stmt->bindValue(':genero', $this->idGenero, PDO::PARAM_INT);
                $stmt->bindValue(':direccion', $this->direccion, PDO::PARAM_STR);
                $stmt->bindValue(':duracion', $this->duracion, PDO::PARAM_INT);
                $stmt->bindValue(':argumento', $this->argumento, PDO::PARAM_STR);
                $stmt->bindValue(':anio', $this->anio, PDO::PARAM_INT);
                
                $stmt->execute();

                $filasCreadas = $stmt->rowCount();
                if($filasCreadas === 0){
                    return DBResult::XYZ_DB_OPNOTFULFILLED;
                }

                // Almacenar el id autogenerado por la BD
                $this->setId((int) $pdo->lastInsertId());

                return $filasCreadas;

            } else {
                $query = 'UPDATE peliculas SET titulo = :titulo, genero = :genero, duracion = :duracion, argumento = :argumento, anio = :anio WHERE id = :id';
                $stmt = $pdo->prepare($query);

                $stmt->bindValue(':titulo', $this->titulo, PDO::PARAM_STR);
                $stmt->bindValue(':genero', $this->idGenero, PDO::PARAM_INT);
                $stmt->bindValue(':direccion', $this->direccion, PDO::PARAM_STR);
                $stmt->bindValue(':duracion', $this->duracion, PDO::PARAM_INT);
                $stmt->bindValue(':argumento', $this->argumento, PDO::PARAM_STR);
                $stmt->bindValue(':anio', $this->anio, PDO::PARAM_INT);
                $stmt->bindValue(':id', $this->id, PDO::PARAM_INT);

                $stmt->execute();

                $filasActualizadas = $stmt->rowCount();
                if($filasActualizadas === 0){
                    return DBResult::XYZ_DB_OPNOTFULFILLED;
                }

                return $filasActualizadas;
                
            }
        } catch (PDOException $e){
            return DBResult::XYZ_DB_EXCEPTION;
        }
    }

    /**
     * Recupera la película con el id indicado y retorna una instancia con sus datos.
     *
     * @param PDO $pdo Conexión activa a la base de datos.
     * @param int $id  Clave primaria del registro a recuperar.
     * @return DBResult|EntidadIdentificableVRF Instancia Pelicula con los datos, o DBResult en caso de error.
     */

    public static function rescatar(PDO $pdo, int $id): DBResult|EntidadIdentificableVRF {
        try {
            $query = 'SELECT id, titulo, genero, direccion, duracion, argumento, anio FROM peliculas WHERE id = :id';
            $stmt = $pdo-> prepare($query);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            $fila = $stmt->fetch(PDO::FETCH_ASSOC);
            if($fila === false){
                return DBResult::XYZ_DB_EMPTYRESULT;
            }

            $pelicula = new Pelicula();
            $pelicula->setId((int)$fila['id']);
            $pelicula->setTitulo($fila['titulo']);
            $pelicula->setIdGenero((int)$fila['genero']);
            $pelicula->setDireccion($fila['direccion']);
            $pelicula->setDuracion($fila['duracion']);
            $pelicula->setArgumento($fila['argumento']);
            $pelicula->setAnio($fila['anio']);

            return $pelicula;

        } catch (PDOException $e){
            return DBResult::XYZ_DB_EXCEPTION;
        }
    }

    /**
     * Borra la película con el id indicado de la base de datos.
     *
     * @param PDO $pdo Conexión activa a la base de datos.
     * @param int $id  Clave primaria del registro a borrar.
     * @return DBResult|int Número de filas afectadas, o DBResult en caso de error.
     */

    public static function borrar(PDO $pdo, int $id): DBResult|int {
        try{
            $query = 'DELETE FROM peliculas WHERE id = :id';
            $stmt = $pdo-> prepare($query);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            $filasAfectadas = $stmt->rowCount();
            if ($filasAfectadas === 0){
                return DBResult::XYZ_DB_OPNOTFULFILLED;
            }
            return $filasAfectadas;

        } catch (PDOException $e){
            return DBResult::XYZ_DB_EXCEPTION;
        }
    } 

    //constructor para pasar el id
    public function __construct(?int $id = null, ?string $titulo = null, ?int $idGenero = null, ?string $direccion = null, ?int $duracion = null,      ?string $argumento = null, ?int $anio = null) {
        $this->id = $id;
        $this->titulo = $titulo; 
        $this->idGenero = $idGenero; 
        $this->direccion = $direccion; 
        $this->duracion = $duracion; 
        $this->argumento = $argumento;
        $this->anio = $anio;  
    }


}