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

require_once dirname(__DIR__, 1) . '/funciones/util.php';

$directorioVendor = obtenerDirectorioVendor();

if (!$directorioVendor) {
    echo respuesta(
        false, null,
        'Archivo vendor/autoload.php no encontrado en la raíz del proyecto.'
    );

    exit();
}

require_once $directorioVendor . '/autoload.php';

use Escrud\Configuracion;
use Escrud\Controladores\ApiControlador;

if (isset($_GET['api'])) {
    $peticion = obtenerPeticion();

    Configuracion::inicializar($peticion->config);

    switch ($_GET['api']) {
    case 'registros-obtener':
        $apiControlador = new ApiControlador($peticion);
        echo $apiControlador->obtenerRegistros();
        break;
    case 'registro-obtener':
        $apiControlador = new ApiControlador($peticion);
        echo $apiControlador->obtenerRegistro();
        break;
    case 'paginado-obtener':
        $apiControlador = new ApiControlador($peticion);
        echo $apiControlador->obtenerPaginado();
        break;
    }
}

if (isset($_POST['api'])) {
    $peticion = obtenerPeticion();

    Configuracion::inicializar($peticion->config);

    switch ($_POST['api']) {
    case 'crear':
        $apiControlador = new ApiControlador($peticion);
        echo $apiControlador->crear();
        break;
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'PUT') {
    $peticion = obtenerPeticion();

    Configuracion::inicializar($peticion->config);

    switch ($peticion->api) {
    case 'editar':
        $apiControlador = new ApiControlador($peticion);
        echo $apiControlador->editar();
        break;
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    $peticion = obtenerPeticion();

    Configuracion::inicializar($peticion->config);

    switch ($peticion->api) {
    case 'eliminar':
        $apiControlador = new ApiControlador($peticion);
        echo $apiControlador->eliminar();
        break;
    }
}
