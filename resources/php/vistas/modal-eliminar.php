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

$peticion = file_get_contents('php://input');
$peticion = json_decode($peticion);
$peticion->textos = (array) $peticion->textos;
$elementoId = $peticion->propiedades->elementoId;
$encabezado = json_encode($peticion->encabezado);
$propiedades = json_encode($peticion->propiedades);
$config = $peticion->config;
$textos = json_encode($peticion->textos);

?>

<div class="escrud-modal" style="max-width: 400px;">
    <div class="escrud-modal-encabezado">
        <h3>Confirmar eliminación</h3>
        <button class="escrud-btn-icono" onclick="cerrarModal('<?= $elementoId; ?>')">
            <svg viewBox="0 0 24 24">
                <path d="M18 6L6 18M6 6l12 12"></path>
            </svg>
        </button>
    </div>
    <p style="font-size: 0.875rem; color: var(--escrud-texto-secundario); margin-bottom: 1rem;">
        <?= sprintf($peticion->textos['CONFIRMACION_ELIMINACION_REGISTRO'], count($peticion->valorLlavesPrimarias)); ?>
    </p>
    <div class="escrud-modal-pie-pagina" style="margin-top: 0;">
        <button type="button" class="escrud-btn escrud-btn-secundario" onclick="cerrarModal('<?= $elementoId; ?>')">
            <?= $peticion->textos['CANCELAR']; ?>
        </button>
        <button
            id="<?= 'escrud-btn-confirmar-' . $elementoId; ?>"
            onclick='eliminar({
                btnId: "<?= 'escrud-btn-confirmar-' . $elementoId; ?>",
                btnTexto: "<?= $peticion->textos['CONFIRMAR']; ?>",
                valorLlavesPrimarias: <?= json_encode($peticion->valorLlavesPrimarias); ?>,
                encabezado: <?= $encabezado; ?>,
                propiedades: <?= $propiedades; ?>,
                config: "<?= $config; ?>",
                textos: <?= $textos; ?>,
                urlBase: "<?= $peticion->urlBase; ?>"
            })'
            class="escrud-btn escrud-btn-peligro">
            <?= $peticion->textos['CONFIRMAR']; ?>
        </button>
    </div>
</div>
