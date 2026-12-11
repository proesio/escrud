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

namespace Escrud;

use Escrud\Excepciones\EscrudExcepcion;

class Texto
{
    /**
     * Textos según el idioma establecido.
     *
     * @var array
     */
    public static $textos = [];

    /**
     * Crea una nueva instancia de la clase Texto.
     *
     * @return void
     */
    public function __construct()
    {
        $this->asignarTextos();
    }

    /**
     * Asigna los textos según el idioma establecido.
     *
     * @return void
     * 
     * @throws \Escrud\Excepciones\EscrudExcepcion
     */
    public function asignarTextos()
    {
        $idioma = Configuracion::config('IDIOMA');

        if ($idioma) {
            switch ($idioma) {
            case 'es':
                self::$textos = include __DIR__ . '/Idiomas/es.php';
                break;
            case 'en':
                self::$textos = include __DIR__ . '/Idiomas/en.php';
                break;
            default:
                throw new EscrudExcepcion(
                    'IDIOMA ' . $idioma . ' desconocido. Idiomas admitidos: es, en.'
                );
                break;
            }
        } else {
            throw new EscrudExcepcion(
                'La constante IDIOMA debe ser inicializada en el método inicializar de la clase Escrud\Configuracion.'
            );
        }
    }

    /**
     * Obtiene los textos según el idioma establecido.
     *
     * @return string
     */
    public static function obtenerTextos()
    {
        return json_encode(self::$textos);
    }
}
