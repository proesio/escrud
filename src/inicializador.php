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

require_once dirname(__DIR__, 2) . '/vendor/autoload.php';

spl_autoload_register(
    function ($archivo) {
        $prefijo = 'Escrud\\';

        $prefijoLongitud = strlen($prefijo);

        if (strncmp($archivo, $prefijo, $prefijoLongitud) === 0) {
            $ruta = str_replace('\\', '/', $archivo);
            $ruta = substr($ruta, $prefijoLongitud);
            $ruta = __DIR__ . '/' . $ruta . '.php';

            if (file_exists($ruta)) {
                include_once $ruta;
            }
        }
    }
);
