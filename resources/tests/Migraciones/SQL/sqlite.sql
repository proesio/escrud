/**
 * Este archivo es parte del proyecto Escrud.
 * 
 * @author    Juan Felipe Valencia Murillo  <juanfe0245@gmail.com>
 * @copyright 2020 - presente  Juan Felipe Valencia Murillo
 * @license   https://opensource.org/licenses/MIT  MIT License
 * @version   GIT:  5.0.0
 * @link      https://escrud.proes.io
 * @since     Fecha inicio de creación del proyecto  2020-05-31
 */

drop table if exists usuarios;
drop table if exists usuario;

create table usuarios (
    id integer primary key autoincrement not null,
    nombres varchar(255) null,
    apellidos varchar(255) null,
    correo varchar(255) null,
    telefono varchar(20) null,
    creado_en timestamp null,
    actualizado_en timestamp null,
    eliminado_en timestamp null
);

create table usuario (
    codigo integer primary key autoincrement not null,
    nombres varchar(255) null,
    apellidos varchar(255) null,
    correo varchar(255) null,
    telefono varchar(20) null,
    fecha_creacion timestamp null,
    fecha_actualizacion timestamp null,
    eliminado_en timestamp null
);
