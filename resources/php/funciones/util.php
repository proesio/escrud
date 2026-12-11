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

use Escrud\Configuracion;

if (!function_exists('urlBase')) {
    /**
     * Obtiene la url base con la ruta especificada.
     *
     * @param string $ruta ruta
     * 
     * @return string
     */
    function urlBase($ruta = '')
    {
        $protocolo = 'http';

        if ((isset($_SERVER['HTTP_X_FORWARDED_PROTO'])
            && $_SERVER['HTTP_X_FORWARDED_PROTO'] == 'https')
            || (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] != 'off')
        ) {
            $protocolo = 'https';
        }

        $httpHost = $_SERVER['HTTP_HOST'];

        $rutaBase = trim(dirname($_SERVER['SCRIPT_NAME']), '/\\');

        $rutaBase = $rutaBase ? '/' . $rutaBase : $rutaBase;

        $rutaPublica = Configuracion::config(
            'RUTA_PUBLICA', 'public/vendor/proesio/escrud'
        );

        return $protocolo . '://' . $httpHost
            . $rutaBase
            . '/' . $rutaPublica
            . '/' . $ruta;
    }
}

if (!function_exists('obtenerPeticion')) {
    /**
     * Obtiene los datos de la petición.
     * 
     * @return object
     */
    function obtenerPeticion()
    {
        if ($_GET) {
            return decodificarPeticion((object) $_GET);
        }

        if ($_POST) {
            return decodificarPeticion((object) $_POST);
        }

        if ($_SERVER['REQUEST_METHOD'] == 'PUT'
            || $_SERVER['REQUEST_METHOD'] == 'DELETE'
        ) {
            return decodificarPeticion(
                json_decode(file_get_contents('php://input'))
            );
        }
    }
}

if (!function_exists('decodificarPeticion')) {
    /**
     * Decodifica la petición.
     *
     * @param object $peticion peticion
     * 
     * @return object
     */
    function decodificarPeticion($peticion)
    {
        $peticion->config = json_decode(desencriptar($peticion->config), true);

        $peticion->encabezado = json_decode($peticion->encabezado, true);

        $peticion->propiedades = json_decode($peticion->propiedades, true);

        if (isset($peticion->busqueda)) {
            $peticion->busqueda = json_decode($peticion->busqueda, true);
        }

        return $peticion;
    }
}

if (!function_exists('encadenarClosure')) {
    /**
     * Convierte una función anónima (Closure) en una cadena de texto.
     *
     * @param Closure $closure closure
     * 
     * @return string
     */
    function encadenarClosure($closure)
    {
        $reflectionFunction = new ReflectionFunction($closure);
        $contenidoArchivo = file_get_contents($reflectionFunction->getFileName());
        $contenidoPartes = explode(PHP_EOL, $contenidoArchivo);

        $contenidoClosurePartes = array_slice(
            $contenidoPartes, 
            ($reflectionFunction->getStartLine() - 1), 
            ($reflectionFunction->getEndLine() 
            - ($reflectionFunction->getStartLine() - 1))
        );

        $contenidoClosurePartes[0] = (
            'function' . explode('function', $contenidoClosurePartes[0])[1]
        );

        $contenidoClosurePartes[count($contenidoClosurePartes) - 1] = (
            explode(
                '}', $contenidoClosurePartes[count($contenidoClosurePartes) - 1]
            )[0] . '}'
        );

        return implode(PHP_EOL, $contenidoClosurePartes);
    }
}

if (!function_exists('serializarClosure')) {
    /**
     * Serializa una función anónima (Closure).
     *
     * @param Closure $closure closure
     * 
     * @return string
     */
    function serializarClosure($closure)
    {
        $closureCadena = encadenarClosure($closure);

        $closureCadena = str_replace(
            ['<', '>'], ['__MENOR_QUE__', '__MAYOR_QUE__'], $closureCadena
        );

        return base64_encode($closureCadena);
    }
}

if (!function_exists('deserializarClosure')) {
    /**
     * Deserializa una función anónima (Closure).
     *
     * @param string $closureSerial closureSerial
     * 
     * @return Closure
     */
    function deserializarClosure($closureSerial)
    {
        $closureCadena = base64_decode($closureSerial);

        $closureCadena = str_replace(
            ['__MENOR_QUE__', '__MAYOR_QUE__'], ['<', '>'], $closureCadena
        );

        $closure = null;

        eval('$closure = ' . $closureCadena . ';');

        return $closure;
    }
}

if (!function_exists('encriptar')) {
    /**
     * Encripta datos.
     *
     * @param string $datos datos
     * 
     * @return string
     */
    function encriptar($datos)
    {
        $cifradoMetodo = 'AES-128-CBC';
        $ivLongitud = openssl_cipher_iv_length($cifradoMetodo);
        $iv = openssl_random_pseudo_bytes($ivLongitud);

        $encriptado = openssl_encrypt(
            $datos ?? '', $cifradoMetodo,
            obtenerClaveCifrado(), 0, $iv
        );

        return base64_encode(
            json_encode(
                [
                    'DATOS' => $encriptado,
                    'IV' => base64_encode($iv)
                ]
            )
        );
    }
}

if (!function_exists('desencriptar')) {
    /**
     * Desencripta datos.
     *
     * @param string $encriptado encriptado
     * 
     * @return string
     */
    function desencriptar($encriptado)
    {
        $encriptado = json_decode(base64_decode($encriptado), true);

        return openssl_decrypt(
            $encriptado['DATOS'], 'AES-128-CBC', 
            obtenerClaveCifrado(), 0, base64_decode($encriptado['IV'])
        );
    }
}

if (!function_exists('obtenerClaveCifrado')) {
    /**
     * Obtiene la clase de cifrado.
     * 
     * @return string
     */
    function obtenerClaveCifrado()
    {
        $rutaBase = sys_get_temp_dir();

        $archivoClave = $rutaBase . '/proesio.escrud.clave';

        if (file_exists($archivoClave)) {
            return trim(file_get_contents($archivoClave));
        }

        $clave = bin2hex(random_bytes(32));

        file_put_contents($archivoClave, $clave);

        return $clave;
    }
}

if (!function_exists('obtenerDirectorioVendor')) {
    /**
     * Obtiene el directorio vendor.
     * 
     * @param string $directorioActual directorioActual
     * 
     * @return string|null
     */
    function obtenerDirectorioVendor($directorioActual = __DIR__)
    {
        $rutaVendor = null;

        while ($directorioActual !== dirname($directorioActual)) {
            if (file_exists($directorioActual . '/vendor/autoload.php')) {
                $rutaVendor = $directorioActual . '/vendor';

                break;
            }

            $directorioActual = dirname($directorioActual);
        }

        return $rutaVendor;
    }
}

if (!function_exists('respuesta')) {
    /**
     * Formatea la respuesta a una petición.
     * 
     * @param boolean           $estado  estado
     * @param null|array|object $datos   datos
     * @param null|string       $mensaje mensaje
     *
     * @return string
     */
    function respuesta($estado, $datos = null, $mensaje = null)
    {
        header('Content-Type: application/json; charset=utf-8');

        return json_encode(
            [
                'estado' => $estado,
                'datos' => $datos,
                'mensaje' => $mensaje
            ]
        );
    }
}
