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

if (!function_exists('obtenerPaginado')) {
    /**
     * Obtiene el paginado automático según los registros de la tabla.
     *
     * @param int $cantidadRegistros  cantidadRegistros
     * @param int $registrosPorPagina registrosPorPagina
     * 
     * @return array
     */
    function obtenerPaginado($cantidadRegistros, $registrosPorPagina = 5)
    {
        $paginado = ['total' => $cantidadRegistros];

        if ($cantidadRegistros >= 100) {
            $paginado['paginado'] = [5, 10, 25, 50, 100];
        } elseif ($cantidadRegistros >= 50 && $cantidadRegistros < 100) {
            $paginado['paginado'] = [5, 10, 25, 50];
        } elseif ($cantidadRegistros >= 25 && $cantidadRegistros < 50) {
            $paginado['paginado'] = [5, 10, 25];
        } elseif ($cantidadRegistros >= 10 && $cantidadRegistros < 25) {
            $paginado['paginado'] = [5, 10];
        } else {
            $paginado['paginado'] = null;
        }

        if ($paginado['paginado']) {
            $paginado['paginado'][] = $registrosPorPagina;

            $paginado['paginado'] = (
                array_values(
                    array_unique($paginado['paginado'])
                )
            );

            sort($paginado['paginado']);
        }

        return $paginado;
    }
}

if (!function_exists('obtenerCasillaEncabezado')) {
    /**
     * Verifica y obtiene la casilla del encabezado 
     * según las propiedades visibles y ocultos.
     *
     * @param string $columna     columna
     * @param object $propiedades propiedades
     * 
     * @return string|null
     */
    function obtenerCasillaEncabezado($columna, $propiedades)
    {
        $condicion = !empty($propiedades->visibles)
            ? in_array($columna, $propiedades->visibles)
            : !in_array($columna, $propiedades->ocultos);

        if ($condicion) {
            foreach ($propiedades->alias as $clave => $valor) {
                if ($columna == $clave) {
                    $columna = $valor;
                    break;
                }
            }

            return $columna;
        }

        return null;
    }
}

if (!function_exists('validarCampoBuscable')) {
    /**
     * Verifica las columnas que pueden ser buscadas.
     *
     * @param string $columna     columna
     * @param object $propiedades propiedades
     * 
     * @return boolean
     */
    function validarCampoBuscable($columna, $propiedades)
    {
        return !empty($propiedades->buscables)
            ? in_array($columna, $propiedades->buscables)
            : !in_array($columna, $propiedades->noBuscables);
    }
}

if (!function_exists('validarCasillaRegistro')) {
    /**
     * Valida la casilla del registro según los propiedades visibles y ocultos.
     *
     * @param string $columna     columna
     * @param object $propiedades propiedades
     * 
     * @return boolean
     */
    function validarCasillaRegistro($columna, $propiedades)
    {
        $condicion = !empty($propiedades->visibles)
            ? in_array($columna, $propiedades->visibles)
            : !in_array($columna, $propiedades->ocultos);

        if ($condicion && $columna != '__ID__') {
            return true;
        }

        return false;
    }
}

if (!function_exists('resaltarBusqueda')) {
    /**
     * Resalta el criterio de búsqueda en los registros de la tabla renderizada.
     *
     * @param string $dato     dato
     * @param string $busqueda busqueda
     * 
     * @return string
     */
    function resaltarBusqueda($dato, $busqueda)
    {
        if (empty($busqueda)) {
            return $dato;
        }

        $busquedaMinuscula = mb_strtolower($busqueda, 'UTF-8');

        $mapaVocales = [
            'a' => '[aáàäâãåÁÀÄÂÃÅ]',
            'e' => '[eéèëêÉÈËÊ]',
            'i' => '[iíìïîÍÌÏÎ]',
            'o' => '[oóòöôõÓÒÖÔÕ]',
            'u' => '[uúùüûÚÙÜÛ]',
            'n' => '[nñÑ]'
        ];

        $patron = isset($mapaVocales[$busquedaMinuscula]) 
            ? $mapaVocales[$busquedaMinuscula] 
            : preg_quote($busqueda, '');

        return mb_eregi_replace($patron, '<strong>\\0</strong>', $dato);
    }
}
