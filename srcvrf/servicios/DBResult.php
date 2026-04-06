<?php
namespace VRF04\servicios;

/**
 * Enumerado que representa los posibles resultados de error en operaciones con la base de datos.
 *
 * Se utiliza como valor de retorno en los métodos del modelo cuando una operación
 * no puede completarse con éxito.
 *
 * @author Valle Ruiz
 */
enum DBResult: int {
    case XYZ_DB_EXCEPTION = -1;
    case XYZ_DB_OPNOTFULFILLED = -2;
    case XYZ_DB_NOCOLS_AFFECTED = -3; //OPCIONAL
    case XYZ_DB_EMPTYRESULT = -4;
}