<?php

class Tutor extends Base
{
    function __construct()
    {
        $this->tabla = 'personas';
        $this->ip    = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
    }

    function get_rows($consulta=[])
    {
        if (!isset($consulta['where'])) {
            $consulta['where'] = [];
        }
        $consulta['where']['tipo'] = 'T';
        return parent::get_rows($consulta);
    }

    function insertar($registro)
    {
        $registro['tipo'] = 'T';
        return parent::insertar($registro);
    }
}
