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

require_once dirname(__DIR__, 1) . '/php/funciones/util.php';

$directorioVendor = obtenerDirectorioVendor();

if (!$directorioVendor) {
    exit('Archivo <strong>vendor/autoload.php</strong> no encontrado en la raíz del proyecto.');
}

require_once $directorioVendor . '/autoload.php';

require_once __DIR__ . '/funciones.php';

$conexiones = include_once __DIR__ . '/config.php';

use Escrud\Escrud;
use Escrud\Configuracion;
use Escrud\Excepciones\EscrudExcepcion;

try {
    Configuracion::inicializar($conexiones, 'mysql');
} catch (EscrudExcepcion $e) {
    d($e->getMessage());
} catch (Exception $e) {
    d($e->getMessage());
}

?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Escrud - CRUD en Español</title>

</head>

<body>

<?php

try {
    Escrud::tabla('usuarios')
        ->visibles('nombres', 'apellidos', 'correo', 'telefono', 'creado_en', 'actualizado_en')
        ->insertables('nombres', 'apellidos', 'correo', 'telefono')
        ->actualizables('nombres', 'apellidos', 'correo', 'telefono')
        ->buscables('nombres', 'apellidos', 'correo', 'telefono')
        ->alias(
            [
                'nombres' => 'Nombres', 
                'apellidos' => 'Apellidos', 
                'correo' => 'Correo electrónico', 
                'telefono' => 'Teléfono',
                'creado_en' => 'Creación',
                'actualizado_en' => 'Actualización'
            ]
        )
        ->ordenarPor('id', 'desc')
        ->titulo('Mysql - usuarios')
        ->mutadores(
            [
                'nombres' => function ($valor) {
                    if ($valor) {
                        return strtoupper($valor);
                    }

                    return $valor;
                },
                'apellidos' => function ($valor) {
                    if ($valor) {
                        return strtoupper($valor);
                    }

                    return $valor;
                }
            ]
        )
        ->accesores(
            [
                'creado_en' => function ($valor) {
                    if ($valor) {
                        $dateTime = new DateTime($valor);

                        return $dateTime->format('d-m-Y H:i:s');
                    }
                },
                'actualizado_en' => function ($valor) {
                    if ($valor) {
                        $dateTime = new DateTime($valor);

                        return $dateTime->format('d-m-Y H:i:s');
                    }
                }
            ]
        )
        ->marcadores(
            [
                'nombres' => 'Ingresar nombres',
                'apellidos' => 'Ingresar apellidos',
                'correo' => 'Ingresar correo electrónico',
                'telefono' => 'Ingresar teléfono'
            ]
        )
        ->porPagina(10)
        ->renderizar();

    Escrud::conexion('pgsql')
        ->tabla('usuarios')
        ->ocultos('id')
        ->insertables('nombres', 'apellidos', 'correo', 'telefono')
        ->actualizables('nombres', 'apellidos', 'correo', 'telefono')
        ->noBuscables('creado_en', 'actualizado_en')
        ->alias(
            [
                'nombres' => 'Nombres', 
                'apellidos' => 'Apellidos', 
                'correo' => 'Correo electrónico', 
                'telefono' => 'Teléfono',
                'creado_en' => 'Creación',
                'actualizado_en' => 'Actualización'
            ]
        )
        ->ordenarPor('id', 'desc')
        ->titulo('Pgsql - usuarios')
        ->mutadores(
            [
                'nombres' => function ($valor) {
                    if ($valor) {
                        return strtoupper($valor);
                    }

                    return $valor;
                },
                'apellidos' => function ($valor) {
                    if ($valor) {
                        return strtoupper($valor);
                    }

                    return $valor;
                }
            ]
        )
        ->accesores(
            [
                'creado_en' => function ($valor) {
                    if ($valor) {
                        $dateTime = new DateTime($valor);

                        return $dateTime->format('d-m-Y H:i:s');
                    }
                },
                'actualizado_en' => function ($valor) {
                    if ($valor) {
                        $dateTime = new DateTime($valor);

                        return $dateTime->format('d-m-Y H:i:s');
                    }
                }
            ]
        )
        ->renderizar();

    Escrud::conexion('sqlite')
        ->tabla('usuarios')
        ->visibles('nombres', 'apellidos', 'correo', 'telefono', 'creado_en', 'actualizado_en')
        ->insertables('nombres', 'apellidos', 'correo', 'telefono')
        ->actualizables('nombres', 'apellidos', 'correo', 'telefono')
        ->buscables('nombres', 'apellidos', 'correo', 'telefono')
        ->alias(
            [
                'nombres' => 'Nombres', 
                'apellidos' => 'Apellidos', 
                'correo' => 'Correo electrónico', 
                'telefono' => 'Teléfono',
                'creado_en' => 'Creación',
                'actualizado_en' => 'Actualización'
            ]
        )
        ->ordenarPor('id', 'desc')
        ->titulo('Sqlite - usuarios')
        ->mutadores(
            [
                'nombres' => function ($valor) {
                    if ($valor) {
                        return strtoupper($valor);
                    }

                    return $valor;
                },
                'apellidos' => function ($valor) {
                    if ($valor) {
                        return strtoupper($valor);
                    }

                    return $valor;
                }
            ]
        )
        ->accesores(
            [
                'creado_en' => function ($valor) {
                    if ($valor) {
                        $dateTime = new DateTime($valor);

                        return $dateTime->format('d-m-Y H:i:s');
                    }
                },
                'actualizado_en' => function ($valor) {
                    if ($valor) {
                        $dateTime = new DateTime($valor);

                        return $dateTime->format('d-m-Y H:i:s');
                    }
                }
            ]
        )
        ->renderizar();

    Escrud::conexion('sqlsrv')
        ->tabla('usuarios')
        ->visibles('nombres', 'apellidos', 'correo', 'telefono', 'creado_en', 'actualizado_en')
        ->insertables('nombres', 'apellidos', 'correo', 'telefono')
        ->actualizables('nombres', 'apellidos', 'correo', 'telefono')
        ->buscables('nombres', 'apellidos', 'correo', 'telefono')
        ->alias(
            [
                'nombres' => 'Nombres', 
                'apellidos' => 'Apellidos', 
                'correo' => 'Correo electrónico', 
                'telefono' => 'Teléfono',
                'creado_en' => 'Creación',
                'actualizado_en' => 'Actualización'
            ]
        )
        ->ordenarPor('id', 'desc')
        ->titulo('Sqlsrv - usuarios')
        ->mutadores(
            [
                'nombres' => function ($valor) {
                    if ($valor) {
                        return strtoupper($valor);
                    }

                    return $valor;
                },
                'apellidos' => function ($valor) {
                    if ($valor) {
                        return strtoupper($valor);
                    }

                    return $valor;
                }
            ]
        )
        ->accesores(
            [
                'creado_en' => function ($valor) {
                    if ($valor) {
                        $dateTime = new DateTime($valor);

                        return $dateTime->format('d-m-Y H:i:s');
                    }
                },
                'actualizado_en' => function ($valor) {
                    if ($valor) {
                        $dateTime = new DateTime($valor);

                        return $dateTime->format('d-m-Y H:i:s');
                    }
                }
            ]
        )
        ->renderizar();

    Escrud::conexion('mysql')
        ->tabla('usuario')
        ->llavePrimaria('codigo')
        ->visibles('nombres', 'apellidos', 'correo', 'telefono', 'fecha_creacion', 'fecha_actualizacion')
        ->insertables('nombres', 'apellidos', 'correo', 'telefono')
        ->actualizables('nombres', 'apellidos', 'correo', 'telefono')
        ->buscables('nombres', 'apellidos', 'correo', 'telefono')
        ->alias(
            [
                'nombres' => 'Nombres', 
                'apellidos' => 'Apellidos', 
                'correo' => 'Correo electrónico', 
                'telefono' => 'Teléfono',
                'fecha_creacion' => 'Creación',
                'fecha_actualizacion' => 'Actualización'
            ]
        )
        ->creadoEn('fecha_creacion')
        ->actualizadoEn('fecha_actualizacion')
        ->ordenarPor('codigo', 'desc')
        ->titulo('Mysql - usuario')
        ->mutadores(
            [
                'nombres' => function ($valor) {
                    if ($valor) {
                        return strtoupper($valor);
                    }

                    return $valor;
                },
                'apellidos' => function ($valor) {
                    if ($valor) {
                        return strtoupper($valor);
                    }

                    return $valor;
                }
            ]
        )
        ->accesores(
            [
                'fecha_creacion' => function ($valor) {
                    if ($valor) {
                        $dateTime = new DateTime($valor);

                        return $dateTime->format('d-m-Y H:i:s');
                    }
                },
                'fecha_actualizacion' => function ($valor) {
                    if ($valor) {
                        $dateTime = new DateTime($valor);

                        return $dateTime->format('d-m-Y H:i:s');
                    }
                }
            ]
        )
        ->renderizar();

    Escrud::conexion('pgsql')
        ->tabla('usuario')
        ->llavePrimaria('codigo')
        ->ocultos('codigo')
        ->insertables('nombres', 'apellidos', 'correo', 'telefono')
        ->actualizables('nombres', 'apellidos', 'correo', 'telefono')
        ->noBuscables('fecha_creacion', 'fecha_actualizacion')
        ->alias(
            [
                'nombres' => 'Nombres', 
                'apellidos' => 'Apellidos', 
                'correo' => 'Correo electrónico', 
                'telefono' => 'Teléfono',
                'fecha_creacion' => 'Creación',
                'fecha_actualizacion' => 'Actualización'
            ]
        )
        ->creadoEn('fecha_creacion')
        ->actualizadoEn('fecha_actualizacion')
        ->ordenarPor('codigo', 'desc')
        ->titulo('Pgsql - usuario')
        ->mutadores(
            [
                'nombres' => function ($valor) {
                    if ($valor) {
                        return strtoupper($valor);
                    }

                    return $valor;
                },
                'apellidos' => function ($valor) {
                    if ($valor) {
                        return strtoupper($valor);
                    }

                    return $valor;
                }
            ]
        )
        ->accesores(
            [
                'fecha_creacion' => function ($valor) {
                    if ($valor) {
                        $dateTime = new DateTime($valor);

                        return $dateTime->format('d-m-Y H:i:s');
                    }
                },
                'fecha_actualizacion' => function ($valor) {
                    if ($valor) {
                        $dateTime = new DateTime($valor);

                        return $dateTime->format('d-m-Y H:i:s');
                    }
                }
            ]
        )
        ->renderizar();

    Escrud::conexion('sqlite')
        ->tabla('usuario')
        ->llavePrimaria('codigo')
        ->visibles('nombres', 'apellidos', 'correo', 'telefono', 'fecha_creacion', 'fecha_actualizacion')
        ->insertables('nombres', 'apellidos', 'correo', 'telefono')
        ->actualizables('nombres', 'apellidos', 'correo', 'telefono')
        ->buscables('nombres', 'apellidos', 'correo', 'telefono')
        ->alias(
            [
                'nombres' => 'Nombres', 
                'apellidos' => 'Apellidos', 
                'correo' => 'Correo electrónico', 
                'telefono' => 'Teléfono',
                'fecha_creacion' => 'Creación',
                'fecha_actualizacion' => 'Actualización'
            ]
        )
        ->creadoEn('fecha_creacion')
        ->actualizadoEn('fecha_actualizacion')
        ->ordenarPor('codigo', 'desc')
        ->titulo('Sqlite - usuario')
        ->mutadores(
            [
                'nombres' => function ($valor) {
                    if ($valor) {
                        return strtoupper($valor);
                    }

                    return $valor;
                },
                'apellidos' => function ($valor) {
                    if ($valor) {
                        return strtoupper($valor);
                    }

                    return $valor;
                }
            ]
        )
        ->accesores(
            [
                'fecha_creacion' => function ($valor) {
                    if ($valor) {
                        $dateTime = new DateTime($valor);

                        return $dateTime->format('d-m-Y H:i:s');
                    }
                },
                'fecha_actualizacion' => function ($valor) {
                    if ($valor) {
                        $dateTime = new DateTime($valor);

                        return $dateTime->format('d-m-Y H:i:s');
                    }
                }
            ]
        )
        ->renderizar();

    Escrud::conexion('sqlsrv')
        ->tabla('usuario')
        ->llavePrimaria('codigo')
        ->visibles('nombres', 'apellidos', 'correo', 'telefono', 'fecha_creacion', 'fecha_actualizacion')
        ->insertables('nombres', 'apellidos', 'correo', 'telefono')
        ->actualizables('nombres', 'apellidos', 'correo', 'telefono')
        ->buscables('nombres', 'apellidos', 'correo', 'telefono')
        ->alias(
            [
                'nombres' => 'Nombres', 
                'apellidos' => 'Apellidos', 
                'correo' => 'Correo electrónico', 
                'telefono' => 'Teléfono',
                'fecha_creacion' => 'Creación',
                'fecha_actualizacion' => 'Actualización'
            ]
        )
        ->creadoEn('fecha_creacion')
        ->actualizadoEn('fecha_actualizacion')
        ->ordenarPor('codigo', 'desc')
        ->titulo('Sqlsrv - usuario')
        ->mutadores(
            [
                'nombres' => function ($valor) {
                    if ($valor) {
                        return strtoupper($valor);
                    }

                    return $valor;
                },
                'apellidos' => function ($valor) {
                    if ($valor) {
                        return strtoupper($valor);
                    }

                    return $valor;
                }
            ]
        )
        ->accesores(
            [
                'fecha_creacion' => function ($valor) {
                    if ($valor) {
                        $dateTime = new DateTime($valor);

                        return $dateTime->format('d-m-Y H:i:s');
                    }
                },
                'fecha_actualizacion' => function ($valor) {
                    if ($valor) {
                        $dateTime = new DateTime($valor);

                        return $dateTime->format('d-m-Y H:i:s');
                    }
                }
            ]
        )
        ->renderizar();
} catch (EscrudExcepcion $e) {
    dd($e->getMessage());
} catch (Exception $e) {
    dd($e->getMessage());
}

?>

</body>

</html>
