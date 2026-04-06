<?php
namespace VRF04\modelo;

/**
 * Clase abstracta base para todas las entidades con identificador único en la base de datos.
 *
 * Proporciona el atributo $id y sus métodos getter y setter.
 *
 * @author Valle Ruiz
 */
abstract class EntidadIdentificableVRF{
    //Atributo protegido llamado id tipo int que puede ser nulo (?int). Su valor por defecto será null.
    protected ?int $id = null;

    
    /**
    * método público llamado getId que permitirá obtener el valor de dicho atributo.
    *
    * @return int|null El identificador, o null si la entidad no ha sido persistida.
    */
    public function getId(): ?int {
        return $this->id;
    }

    
    /**
    * Método protegido llamado setId que permitirá establecer el valor de dicho atributo.
    *
    * @param int|null $id El identificador a establecer.
    * @return void
    */
    protected function setId(?int $id): void {
        $this->id = $id;
    }
}

?>