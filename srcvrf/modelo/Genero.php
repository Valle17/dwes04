<?php

namespace VRF04\modelo;

/**
 * Entidad que encapsula la información de un género de película.
 *
 * Hereda el atributo $id y sus métodos de EntidadIdentificableVRF.
 *
 * @author Valle Ruiz
 */

class Genero extends EntidadIdentificableVRF {
    //Atributo privado llamado $nombre
    private ?string $nombre = null; 

    /**
     * Retorna el nombre del género.
     *
     * @return string|null El nombre del género, o null si no ha sido establecido.
     */
    public function getNombre(): ?string {
        return $this -> nombre;
    }

    /**
     * Establece el nombre del género.
     *
     * @param string $nombre El nombre del género.
     * @return void
     */
    public function setNombre (string $nombre){
        $this->nombre = $nombre; 
    }

    //constructor para pasar el id
    public function __construct(?int $id = null, ?string $nombre = null) {
        $this->id = $id;
        $this->nombre = $nombre;
    }
}