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

namespace Escrud\Controladores;

use Exception;
use PIPE\PIPE;
use PDOException;
use PIPE\Configuracion;
use Escrud\Modelos\Tabla;
use PIPE\Excepciones\ORMExcepcion;
use PIPE\Excepciones\SQLExcepcion;

class ApiControlador
{
    /**
     * Datos de la petición realizada.
     *
     * @var object|null
     */
    private $_peticion = null;

    /**
     * Crea una nueva instancia de la clase Peticion.
     *
     * @param object $peticion peticion
     * 
     * @return void
     */
    public function __construct($peticion)
    {
        $this->_peticion = $peticion;

        Tabla::$tabla = $peticion->config['BD_TABLA'];
        Tabla::$llavePrimaria = $peticion->propiedades['llavePrimaria'];
        Tabla::$creadoEn = $peticion->propiedades['creadoEn'];
        Tabla::$actualizadoEn = $peticion->propiedades['actualizadoEn'];
    }

    /**
     * Obtiene los registros de la tabla especificada.
     *
     * @return string
     */
    public function obtenerRegistros()
    {
        $encabezado = $this->_peticion->encabezado ?? [];

        if (!in_array(Tabla::$llavePrimaria, $encabezado)) {
            $encabezado[] = Tabla::$llavePrimaria;
        }

        $tabla = Tabla::seleccionar(...$encabezado);

        $ordenes = $this->_peticion->propiedades['ordenarPor'];

        if (is_array($ordenes) && !empty($ordenes)) {
            $tabla->ordenarPor($ordenes['ordenes'], $ordenes['tipo']);
        }

        $busqueda = $this->_peticion->busqueda;

        if ($busqueda && $busqueda['valor']) {
            $tabla->dondeCrudo(
                $this->_obtenerSentenciaComo(
                    $busqueda['campo'], $busqueda['valor']
                )
            );
        } else {
            $tabla->dondeCrudo('1 = 1');
        }

        $tabla->limite(
            $this->_peticion->cantidad, $this->_peticion->inicio
        );

        $registros = $tabla->obtener();
        $accesores = $this->_peticion->propiedades['accesores'];

        if ($accesores) {
            foreach ($registros as $claveRegistro => $valorRegistro) {
                foreach ($accesores as $claveAccesor => $valorAccesor) {
                    $closure = deserializarClosure($valorAccesor);

                    $registros[$claveRegistro]->{$claveAccesor} = (
                        $closure($valorRegistro->{$claveAccesor})
                    );
                }
            }
        }

        return respuesta(true, $registros);
    }

    /**
     * Obtiene un registro de la tabla especificada.
     *
     * @return string
     */
    public function obtenerRegistro()
    {
        $registro = Tabla::dondeCrudo(
            $this->_peticion->propiedades['llavePrimaria'] . ' = ?',
            [$this->_peticion->valorLlavePrimaria]
        )->primero();

        return respuesta(true, $registro);
    }

    /**
     * Crea un nuevo registro en la tabla especificada.
     *
     * @return string
     */
    public function crear()
    {
        try {
            $registro = json_decode($this->_peticion->registro, true);
            $mutadores = $this->_peticion->propiedades['mutadores'];

            if ($mutadores) {
                foreach ($mutadores as $clave => $valor) {
                    $closure = deserializarClosure($valor);
                    $registro[$clave] = $closure($registro[$clave]);
                }
            }

            $tabla = new Tabla();
            $insercion = $tabla->insertar($registro);

            return respuesta($insercion ? true : false);
        } catch (ORMExcepcion $e) {
            return respuesta(false, null, $e->getMessage());
        } catch (SQLExcepcion $e) {
            return respuesta(false, null, $e->getMessage());
        } catch (PDOException $e) {
            return respuesta(false, null, $e->getMessage());
        } catch (Exception $e) {
            return respuesta(false, null, $e->getMessage());
        }
    }

    /**
     * Edita un registro en la tabla especificada.
     *
     * @return string
     */
    public function editar()
    {
        try {
            $registro = (array) $this->_peticion->registro;
            $mutadores = $this->_peticion->propiedades['mutadores'];

            if ($mutadores) {
                foreach ($mutadores as $clave => $valor) {
                    $closure = deserializarClosure($valor);
                    $registro[$clave] = $closure($registro[$clave]);
                }
            }

            Tabla::dondeCrudo(
                $this->_peticion->propiedades['llavePrimaria'] . ' = ?',
                [$this->_peticion->valorLlavePrimaria]
            )->actualizar($registro);

            return respuesta(true);
        } catch (ORMExcepcion $e) {
            return respuesta(false, null, $e->getMessage());
        } catch (SQLExcepcion $e) {
            return respuesta(false, null, $e->getMessage());
        } catch (PDOException $e) {
            return respuesta(false, null, $e->getMessage());
        } catch (Exception $e) {
            return respuesta(false, null, $e->getMessage());
        }
    }

    /**
     * Elimina un registro en la tabla especificada.
     *
     * @return string
     */
    public function eliminar()
    {
        try {
            Tabla::destruir($this->_peticion->valorLlavesPrimarias);

            return respuesta(true);
        } catch (ORMExcepcion $excepcion) {
            return respuesta(false, null, $excepcion->getMessage());
        } catch (SQLExcepcion $excepcion) {
            return respuesta(false, null, $excepcion->getMessage());
        } catch (PDOException $excepcion) {
            return respuesta(false, null, $excepcion->getMessage());
        } catch (Exception $excepcion) {
            return respuesta(false, null, $excepcion->getMessage());
        }
    }

    /**
     * Obtiene el paginado automático según los registros de la tabla.
     *
     * @return string
     */
    public function obtenerPaginado()
    {
        $pipe = PIPE::tabla($this->_peticion->config['BD_TABLA']);

        $busqueda = $this->_peticion->busqueda;

        if ($busqueda && $busqueda['valor']) {
            $pipe->dondeCrudo(
                $this->_obtenerSentenciaComo(
                    $busqueda['campo'], $busqueda['valor']
                )
            );
        } else {
            $pipe->dondeCrudo('1 = 1');
        }

        $paginado = obtenerPaginado(
            $pipe->contar(), $this->_peticion->propiedades['porPagina']
        );

        return respuesta(true, $paginado);
    }

    /**
     * Obtiene sentencia para la cláusula like.
     * 
     * @param string $campo campo
     * @param string $valor valor
     *
     * @return string
     */
    private function _obtenerSentenciaComo($campo, $valor)
    {
        return match (Configuracion::config('BD_CONTROLADOR')) {
            'pgsql' => $campo . " ilike '%" . $valor . "%'",
            default => $campo . " like '%" . $valor . "%'"
        };
    }
}
