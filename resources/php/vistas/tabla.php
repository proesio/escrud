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

use Escrud\Texto;

$propiedades = json_decode($render->_obtenerPropiedades(), true);

?>

<link rel="stylesheet" href="<?= urlBase('css/tabla.css'); ?>">
<link rel="stylesheet" href="<?= urlBase('css/modal.css'); ?>">
<link rel="stylesheet" href="<?= urlBase('css/alertas.css'); ?>">

<div class="escrud-contenedor-general">
    <div id="<?= 'escrud-cargador-inicial-' . $render->_elementoId; ?>" class="escrud-contenedor escrud-activo">
        <?php require __DIR__ . '/tabla-cargador.php'; ?>
    </div>

    <div id="<?= 'escrud-contenedor-' . $render->_elementoId; ?>" class="escrud-contenedor">
        <div class="escrud-tabla-titulo">
            <span>
                <?= $propiedades['titulo']
                    ? substr($propiedades['titulo'], 0, 60)
                    : substr($propiedades['tabla'], 0, 60); ?>
            </span>
        </div>

        <div class="escrud-tabla-contenedor">
            <div class="escrud-tabla-cargador-superpuesto escrud-activo" id="<?= 'escrud-cargador-' . $render->_elementoId; ?>">
                <div class="escrud-cargador"></div>
            </div>

            <div id="<?= 'escrud-tabla-estructura-' . $render->_elementoId; ?>"></div>

            <div id="<?= 'escrud-tabla-paginador-' . $render->_elementoId; ?>" class="escrud-tabla-paginador"></div>
        </div>
    </div>

    <div id="<?= 'escrud-modal-' . $render->_elementoId; ?>" class="escrud-modal-fondo"></div>

    <div id="<?= 'escrud-alerta-' . $render->_elementoId; ?>"></div>
</div>

<script type="text/javascript" src="<?= urlBase('js/util.js'); ?>"></script>
<script type="text/javascript" src="<?= urlBase('js/tabla.js'); ?>"></script>
<script type="text/javascript" src="<?= urlBase('js/modal.js'); ?>"></script>
<script type="text/javascript" src="<?= urlBase('js/alertas.js'); ?>"></script>
<script type="text/javascript" src="<?= urlBase('js/crear.js'); ?>"></script>
<script type="text/javascript" src="<?= urlBase('js/consultar.js'); ?>"></script>
<script type="text/javascript" src="<?= urlBase('js/editar.js'); ?>"></script>
<script type="text/javascript" src="<?= urlBase('js/eliminar.js'); ?>"></script>

<script type="text/javascript">
    async function inicializarTabla(datos) {
        const elementoId = Number(datos.propiedades.elementoId);

        document.getElementById(`escrud-cargador-${elementoId}`).classList.add('escrud-activo');

        if (datos.busqueda && datos.busqueda.valor) {
            const busqueda = document.getElementById(
                `escrud-busqueda-${datos.busqueda.campo}-${elementoId}`
            );

            busqueda.disabled = true;
        }

        datos.registros = (await obtenerRegistros(datos)).datos;
        datos.paginado = (await obtenerPaginado(datos)).datos;

        renderizarTabla(datos);
        renderizarPaginador(datos);
    }

    setTimeout(() => {
        inicializarTabla({
            inicio: 0,
            cantidad: <?= $propiedades['porPagina']; ?>,
            busqueda: '',
            encabezado: <?= $render->_obtenerEncabezado(); ?>,
            propiedades: <?= $render->_obtenerPropiedades(); ?>,
            config: '<?= $render->_obtenerConfiguracion(); ?>',
            textos: <?= Texto::obtenerTextos(); ?>,
            urlBase: '<?= urlBase(); ?>'
        });
    }, (<?= $render->_elementoId; ?>) * 100);
</script>
