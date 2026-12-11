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

require_once dirname(__DIR__, 1) . '/funciones/tabla.php';

$peticion = file_get_contents('php://input');
$peticion = json_decode($peticion);
$peticion->textos = (array) $peticion->textos;
$elementoId = $peticion->propiedades->elementoId;
$encabezado = json_encode($peticion->encabezado);
$registros = json_encode($peticion->registros);
$propiedades = json_encode($peticion->propiedades);
$config = $peticion->config;
$textos = json_encode($peticion->textos);
$busqueda = json_encode($peticion->busqueda);
$acciones = $peticion->propiedades->acciones;

?>

<table>
    <thead>
        <tr>
            <?php if ($acciones->acciones && ($acciones->crear || $acciones->editar || $acciones->eliminar)) : ?>
                <th class="escrud-sticky">
                    <div class="escrud-contenedor-tabla-acciones">
                        <?php if ($acciones->crear) : ?>
                            <button
                                onclick='abrirModalCrear({
                                    encabezado: <?= $encabezado; ?>,
                                    propiedades: <?= $propiedades; ?>,
                                    config: "<?= $config; ?>",
                                    textos: <?= $textos; ?>,
                                    urlBase: "<?= $peticion->urlBase; ?>"
                                })'
                                class="escrud-btn-nuevo">
                                <svg viewBox="0 0 24 24">
                                    <path d="M12 5v14m-7-7h14"></path>
                                </svg>
                                <?= $peticion->textos['NUEVO']; ?>
                            </button>
                        <?php else: ?>
                            <div style="height: 30px;"></div>
                        <?php endif; ?>

                        <?php if ($acciones->eliminar) : ?>
                            <button
                                id="<?= 'escrud-btn-eliminar-seleccion-' . $elementoId; ?>"
                                class="escrud-btn-eliminar"
                                onclick='abrirModalEliminar({
                                    encabezado: <?= $encabezado; ?>,
                                    propiedades: <?= $propiedades; ?>,
                                    config: "<?= $config; ?>",
                                    textos: <?= $textos; ?>,
                                    urlBase: "<?= $peticion->urlBase; ?>",
                                    masivo: true
                                })'>
                                <svg viewBox="0 0 24 24">
                                    <path d="M3 6h18m-2 0v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2"></path>
                                </svg>
                                <?= $peticion->textos['ELIMINAR']; ?>
                            </button>
                        <?php else: ?>
                            <div style="height: 30px;"></div>
                        <?php endif; ?>
                    </div>
                </th>
            <?php endif; ?>

            <?php

            $camposBuscables = '';

            $busquedaHabilitada = false;

            foreach ($peticion->encabezado as $columna) :
                $titulo = obtenerCasillaEncabezado($columna, $peticion->propiedades);
                $buscable = validarCampoBuscable($columna, $peticion->propiedades);

                if ($titulo && $buscable) :
                    $busquedaHabilitada = true;

                    $camposBuscables .= '<th>
                        <input
                            type="search"
                            id="escrud-busqueda-' . $columna . '-' . $elementoId . '"
                            class="escrud-campo-buscador"
                            placeholder="' . $peticion->textos['BUSQUEDA_RAPIDA'] . '"
                            autocomplete="off"
                            oninput=' . "'" . 'buscar({
                                inicio: ' . $peticion->inicio . ',
                                cantidad: ' . $peticion->cantidad . ',
                                busqueda: { campo: "' . $columna . '", valor: this.value },
                                encabezado: ' . $encabezado . ',
                                propiedades: ' . $propiedades . ',
                                config: "' . $config . '",
                                textos: ' . $textos . ',
                                urlBase: "' . $peticion->urlBase . '"
                            })' . "'" . '>
                    </th>';
                elseif ($titulo) :
                    $camposBuscables .= '<th><input type="text" class="escrud-campo-buscador" disabled></th>';
                endif;
            endforeach;

            if (($acciones->acciones && ($acciones->crear || $acciones->editar || $acciones->eliminar)) || $busquedaHabilitada) :
                echo $camposBuscables;
            endif;

            ?>
        </tr>
        <tr>
            <?php if ($acciones->acciones && ($acciones->crear || $acciones->editar || $acciones->eliminar)) : ?>
                <th class="escrud-sticky" style="top: 0;">
                    <?php if ($acciones->eliminar) : ?>
                        <input
                            id="<?= 'escrud-check-' . $elementoId; ?>"
                            type="checkbox"
                            onclick='chequearTodo(<?= $registros; ?>, <?= $propiedades; ?>)'
                            class="escrud-checkbox">
                    <?php endif; ?>
                    <span><?= $peticion->textos['ACCIONES']; ?></span>
                </th>
            <?php endif; ?>

            <?php

            foreach ($peticion->encabezado as $columna) :
                $titulo = obtenerCasillaEncabezado($columna, $peticion->propiedades);

                if ($titulo) :
                    echo '<th>' . $titulo . '</th>';
                endif;
            endforeach;

            ?>
        </tr>
    </thead>
    <tbody>
        <?php if ($peticion->registros) : ?>
            <?php foreach ($peticion->registros as $registro) : ?>
                <?php $registroPivote = json_encode($registro); ?>
                <tr>
                    <?php if ($acciones->acciones && ($acciones->crear || $acciones->editar || $acciones->eliminar)) : ?>
                        <td class="escrud-sticky">
                            <?php if ($acciones->eliminar) : ?>
                                <input
                                    id="<?= 'escrud-check-' . $elementoId . ($registro->{$peticion->propiedades->llavePrimaria}); ?>"
                                    onclick='chequearRegistro(
                                        <?= $registros; ?>, 
                                        <?= $propiedades; ?>,
                                        "<?= 'escrud-check-' . $elementoId . ($registro->{$peticion->propiedades->llavePrimaria}); ?>"
                                    )'
                                    type="checkbox"
                                    class="escrud-checkbox">
                            <?php else: ?>
                                <div style="height: 20px;"></div>
                            <?php endif; ?>

                            <?php if ($acciones->editar) : ?>
                                <button
                                    onclick='abrirModalEditar({
                                        valorLlavePrimaria: <?= $registro->{$peticion->propiedades->llavePrimaria}; ?>,
                                        encabezado: <?= $encabezado; ?>,
                                        propiedades: <?= $propiedades; ?>,
                                        config: "<?= $config; ?>",
                                        textos: <?= $textos; ?>,
                                        urlBase: "<?= $peticion->urlBase; ?>"
                                    })'
                                    class="escrud-btn-icono escrud-editar">
                                    <svg viewBox="0 0 24 24">
                                        <path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"></path>
                                        <path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                    </svg>
                                </button>
                            <?php else: ?>
                                <div style="height: 20px;"></div>
                            <?php endif; ?>

                            <?php if ($acciones->eliminar) : ?>
                                <button
                                    onclick='abrirModalEliminar({
                                        valorLlavesPrimarias: [<?= $registro->{$peticion->propiedades->llavePrimaria}; ?>],
                                        encabezado: <?= $encabezado; ?>,
                                        propiedades: <?= $propiedades; ?>,
                                        config: "<?= $config; ?>",
                                        textos: <?= $textos; ?>,
                                        urlBase: "<?= $peticion->urlBase; ?>"
                                    })'
                                    class="escrud-btn-icono escrud-eliminar">
                                    <svg viewBox="0 0 24 24">
                                        <path d="M3 6h18m-2 0v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2"></path>
                                    </svg>
                                </button>
                            <?php else: ?>
                                <div style="height: 20px;"></div>
                            <?php endif; ?>
                        </td>
                    <?php endif; ?>

                    <?php foreach ($registro as $clave => $dato) :
                        $casilla = validarCasillaRegistro($clave, $peticion->propiedades);

                        if ($casilla) :
                            if ($peticion->busqueda && !empty($peticion->busqueda->valor) && $peticion->busqueda->campo == $clave) :
                                $dato = resaltarBusqueda($dato, $peticion->busqueda->valor);
                            endif;

                            echo '<td>' . $dato . '</td>';
                        endif;
                    endforeach; ?>
                </tr>
            <?php endforeach; ?>
        <?php else : ?>
            <tr>
                <?php if ($acciones->acciones && ($acciones->crear || $acciones->editar || $acciones->eliminar)) : ?>
                    <td class="escrud-sticky" style="height: 45px;"></td>
                <?php endif; ?>
                <td style="text-align: center;" colspan="<?= count($peticion->encabezado) + 1; ?>">
                    <?= $peticion->textos['NO_HAY_REGISTROS']; ?>
                </td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>
