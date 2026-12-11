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

use Composer\Script\Event;

class Instalador
{
    /**
     * Indica el directorio de destino relativo donde se copiarán los recursos.
     *
     * @var string
     */
    private static $_destinoRelativo = 'public/vendor/proesio/escrud';

    /**
     * Publica el directorio resources en la ubicación de destino.
     *
     * @param \Composer\Script\Event $event event
     * 
     * @return void
     */
    public static function publicar(Event $event)
    {
        $composer = $event->getComposer();

        $vendorDir = $composer->getConfig()->get('vendor-dir');

        $raizProyecto = dirname($vendorDir);

        $args = $event->getArguments();

        $destino = isset($args[0])
            ? $raizProyecto . '/' . $args[0]
            : $raizProyecto . '/' . self::$_destinoRelativo;

        $origen = dirname(__DIR__, 1) . '/resources';

        self::_copiar($origen, $destino);

        $event->getIO()->write(
            "<info>Recursos publicados exitosamente en: {$destino}</info>"
        );
    }

    /**
     * Publica el directorio resources en la ubicación de destino.
     *
     * @param string|null $destino destino
     * 
     * @return string
     */
    public static function publicarRecursos($destino = null)
    {
        $destino ??= self::$_destinoRelativo;

        $args = $_SERVER['argv'] ?? [];

        $raizProyecto = dirname(__DIR__, 2);

        $destino = isset($args[0])
            ? $raizProyecto . '/' . $args[0]
            : $raizProyecto . '/' . $destino;

        $origen = dirname(__DIR__, 1) . '/resources';

        self::_copiar($origen, $destino);

        return 'Recursos publicados exitosamente en: ' . $destino;
    }

    /**
     * Copia archivos o directorios desde un origen hacia un destino.
     *
     * @param string $origen  origen
     * @param string $destino destino
     * 
     * @return void
     */
    private static function _copiar($origen, $destino)
    {
        if (!is_dir($destino)) {
            mkdir($destino, 0755, true);
        }

        $dir = opendir($origen);

        while (($archivo = readdir($dir)) !== false) {
            if (($archivo != '.') && ($archivo != '..')) {
                if (is_dir($origen . '/' . $archivo)) {
                    self::_copiar(
                        $origen . '/' . $archivo, $destino . '/' . $archivo
                    );
                } else {
                    copy($origen . '/' . $archivo, $destino . '/' . $archivo);
                }
            }
        }

        closedir($dir);
    }
}
