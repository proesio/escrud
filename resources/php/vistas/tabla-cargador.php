<?php

$acciones = (object) $propiedades['acciones'];

$busquedaHabilitada = (bool) array_diff(
    json_decode($render->_obtenerEncabezado(), true),
    $propiedades['noBuscables']
);

?>

<div class="escrud-tabla-titulo">
    <div class="escrud-tabla-esqueleto-caja escrud-tabla-esqueleto-titulo"></div>
</div>

<div class="escrud-tabla-contenedor">
    <?php if (($acciones->acciones && ($acciones->crear || $acciones->editar || $acciones->eliminar)) || $busquedaHabilitada) : ?>
        <div class="escrud-tabla-esqueleto-fila escrud-tabla-esqueleto-encabezado-fila">
            <?php if ($acciones->acciones && ($acciones->crear || $acciones->editar || $acciones->eliminar)) : ?>
                <div class="escrud-tabla-esqueleto-celda escrud-tabla-esqueleto-col-acciones">
                    <?php if ($acciones->crear) : ?>
                        <div class="escrud-tabla-esqueleto-caja escrud-tabla-esqueleto-btn-nuevo"></div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            <div class="escrud-tabla-esqueleto-celda">
                <div class="escrud-tabla-esqueleto-campo-buscador"></div>
            </div>
            <div class="escrud-tabla-esqueleto-celda">
                <div class="escrud-tabla-esqueleto-campo-buscador"></div>
            </div>
            <div class="escrud-tabla-esqueleto-celda">
                <div class="escrud-tabla-esqueleto-campo-buscador"></div>
            </div>
            <div class="escrud-tabla-esqueleto-celda">
                <div class="escrud-tabla-esqueleto-campo-buscador"></div>
            </div>
            <div class="escrud-tabla-esqueleto-celda">
                <div class="escrud-tabla-esqueleto-campo-buscador"></div>
            </div>
        </div>
    <?php endif; ?>

    <div class="escrud-tabla-esqueleto-fila escrud-tabla-esqueleto-encabezado-fila escrud-tabla-esqueleto-encabezado-inferior">
        <?php if ($acciones->acciones && ($acciones->crear || $acciones->editar || $acciones->eliminar)) : ?>
            <div class="escrud-tabla-esqueleto-celda escrud-tabla-esqueleto-col-acciones">
                <?php if ($acciones->eliminar) : ?>
                    <div class="escrud-tabla-esqueleto-caja escrud-tabla-esqueleto-checkbox"></div>
                <?php endif; ?>
                <div class="escrud-tabla-esqueleto-caja escrud-tabla-esqueleto-texto-corto"></div>
            </div>
        <?php endif; ?>
        <div class="escrud-tabla-esqueleto-celda">
            <div class="escrud-tabla-esqueleto-caja escrud-tabla-esqueleto-texto-corto"></div>
        </div>
        <div class="escrud-tabla-esqueleto-celda">
            <div class="escrud-tabla-esqueleto-caja escrud-tabla-esqueleto-texto-mediano"></div>
        </div>
        <div class="escrud-tabla-esqueleto-celda">
            <div class="escrud-tabla-esqueleto-caja escrud-tabla-esqueleto-texto-largo"></div>
        </div>
        <div class="escrud-tabla-esqueleto-celda">
            <div class="escrud-tabla-esqueleto-caja escrud-tabla-esqueleto-texto-corto"></div>
        </div>
        <div class="escrud-tabla-esqueleto-celda">
            <div class="escrud-tabla-esqueleto-caja escrud-tabla-esqueleto-texto-mediano"></div>
        </div>
    </div>

    <?php for ($i = 1; $i <= $propiedades['porPagina']; $i++) : ?>
        <div class="escrud-tabla-esqueleto-fila">
            <?php if ($acciones->acciones && ($acciones->crear || $acciones->editar || $acciones->eliminar)) : ?>
                <div class="escrud-tabla-esqueleto-celda escrud-tabla-esqueleto-col-acciones">
                    <?php if ($acciones->eliminar) : ?>
                        <div class="escrud-tabla-esqueleto-caja escrud-tabla-esqueleto-checkbox"></div>
                    <?php endif; ?>
                    <?php if ($acciones->editar) : ?>
                        <div class="escrud-tabla-esqueleto-caja escrud-tabla-esqueleto-btn"></div>
                    <?php endif; ?>
                    <?php if ($acciones->eliminar) : ?>
                        <div class="escrud-tabla-esqueleto-caja escrud-tabla-esqueleto-btn"></div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            <div class="escrud-tabla-esqueleto-celda">
                <div class="escrud-tabla-esqueleto-caja escrud-tabla-esqueleto-texto-corto"></div>
            </div>
            <div class="escrud-tabla-esqueleto-celda">
                <div class="escrud-tabla-esqueleto-caja escrud-tabla-esqueleto-texto-mediano"></div>
            </div>
            <div class="escrud-tabla-esqueleto-celda">
                <div class="escrud-tabla-esqueleto-caja escrud-tabla-esqueleto-texto-largo"></div>
            </div>
            <div class="escrud-tabla-esqueleto-celda">
                <div class="escrud-tabla-esqueleto-caja escrud-tabla-esqueleto-texto-corto"></div>
            </div>
            <div class="escrud-tabla-esqueleto-celda">
                <div class="escrud-tabla-esqueleto-caja escrud-tabla-esqueleto-texto-mediano"></div>
            </div>
        </div>
    <?php endfor; ?>

    <div class="escrud-tabla-paginador">
        <div class="escrud-tabla-esqueleto-caja escrud-tabla-esqueleto-paginador-texto"></div>
        <div class="escrud-tabla-paginador-control">
            <div class="escrud-tabla-esqueleto-caja escrud-tabla-esqueleto-paginador-btn"></div>
            <div class="escrud-tabla-esqueleto-caja escrud-tabla-esqueleto-paginador-selector"></div>
            <div class="escrud-tabla-esqueleto-caja escrud-tabla-esqueleto-paginador-btn"></div>
        </div>
    </div>
</div>
