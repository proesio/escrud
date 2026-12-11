<?php

/**
 * Este archivo es parte del proyecto Escrud.
 * 
 * PHP version 8.
 * 
 * @author    Juan Felipe Valencia Murillo  <juanfe0245@gmail.com>
 * @copyright 2020 - presente  Juan Felipe Valencia Murillo
 * @license   https://opensource.org/licenses/MIT  MIT License
 * @version   GIT:  5.0.0
 * @link      https://escrud.proes.io
 * @since     Fecha inicio de creación del proyecto  2020-05-31
 */

namespace Escrud\Tests\Migraciones;

use PIPE\Configuracion;
use PIPE\Migracion\Atributo;
use PIPE\Migracion\Migracion;

class PostgreSQL
{
    /**
     * Ejecuta el proceso de migración.
     * 
     * @return $void
     */
    public static function migrar()
    {
        Configuracion::inicializar($GLOBALS['CONFIG_GLOBAL'], 'pgsql', true);

        Migracion::tabla(['usuarios', 'usuario'])->borrarTabla(true);

        Migracion::tabla('usuarios')
            ->entero('id', (new Atributo)->llavePrimaria()->autoincrementable())
            ->cadena('nombres', 255, (new Atributo)->nulo())
            ->cadena('apellidos', 255, (new Atributo)->nulo())
            ->cadena('correo', 255, (new Atributo)->nulo())
            ->cadena('telefono', 20, (new Atributo)->nulo())
            ->marcaTiempo('creado_en', (new Atributo)->nulo())
            ->marcaTiempo('actualizado_en', (new Atributo)->nulo())
            ->marcaTiempo('eliminado_en', (new Atributo)->nulo())
            ->crearTabla();

        Migracion::tabla('usuario')
            ->entero('codigo', (new Atributo)->llavePrimaria()->autoincrementable())
            ->cadena('nombres', 255, (new Atributo)->nulo())
            ->cadena('apellidos', 255, (new Atributo)->nulo())
            ->cadena('correo', 255, (new Atributo)->nulo())
            ->cadena('telefono', 20, (new Atributo)->nulo())
            ->marcaTiempo('fecha_creacion', (new Atributo)->nulo())
            ->marcaTiempo('fecha_actualizacion', (new Atributo)->nulo())
            ->marcaTiempo('fecha_eliminacion', (new Atributo)->nulo())
            ->crearTabla();
    }
}
