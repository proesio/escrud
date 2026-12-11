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
$propiedades = json_encode($peticion->propiedades);
$config = $peticion->config;
$textos = json_encode($peticion->textos);
$marcadores = (array) $peticion->propiedades->marcadores;

?>

<div class="escrud-modal">
    <div class="escrud-modal-encabezado">
        <h3><?= $peticion->textos['CREAR_REGISTRO']; ?></h3>
        <button class="escrud-btn-icono" onclick="cerrarModal('<?= $elementoId; ?>')">
            <svg viewBox="0 0 24 24">
                <path d="M18 6L6 18M6 6l12 12"></path>
            </svg>
        </button>
    </div>

    <div class="escrud-modal-cuerpo">
        <?php foreach ($peticion->encabezado as $columna) :
            $condicion = (
                (
                    $columna != $peticion->propiedades->creadoEn
                    && $columna != $peticion->propiedades->actualizadoEn
                    && in_array($columna, $peticion->propiedades->insertables)
                )
                ||
                (
                    $columna != $peticion->propiedades->creadoEn
                    && $columna != $peticion->propiedades->actualizadoEn
                    && empty($peticion->propiedades->insertables)
                )
            );

            if ($condicion) : ?>
                <div class="escrud-form-grupo">
                    <label><?= obtenerCasillaEncabezado($columna, $peticion->propiedades) ?? $columna; ?></label>
                    <input
                        type="text"
                        id="<?= 'escrud-campo-' . $columna . $elementoId; ?>"
                        class="escrud-form-control"
                        <?= isset($marcadores[$columna]) ? 'placeholder="' . $marcadores[$columna] . '"' : '' ?>>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
    <div class="escrud-modal-pie-pagina">
        <button
            type="button"
            class="escrud-btn escrud-btn-secundario"
            onclick="cerrarModal('<?= $elementoId; ?>')">
            <?= $peticion->textos['CANCELAR']; ?>
        </button>
        <button
            id="<?= 'escrud-btn-guardar-' . $elementoId; ?>"
            onclick='crear({
                btnId: "<?= 'escrud-btn-guardar-' . $elementoId; ?>",
                btnTexto: "<?= $peticion->textos['GUARDAR']; ?>",
                encabezado: <?= $encabezado; ?>,
                propiedades: <?= $propiedades; ?>,
                config: "<?= $config; ?>",
                textos: <?= $textos; ?>,
                urlBase: "<?= $peticion->urlBase; ?>"
            })'
            class="escrud-btn escrud-btn-exito">
            <?= $peticion->textos['GUARDAR']; ?>
        </button>
    </div>
</div>
