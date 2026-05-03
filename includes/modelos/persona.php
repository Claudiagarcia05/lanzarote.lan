<?php

class Persona extends Base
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
        $consulta['where']['tipo'] = 'P';
        return parent::get_rows($consulta);
    }

    function insertar($registro)
    {
        $registro['tipo'] = 'P';
        // Eliminar valores null para usar el DEFAULT de la columna
        $registro = array_filter($registro, fn($v) => $v !== null && $v !== '');
        return parent::insertar($registro);
    }

    function actualizar($datos, $id)
    {
        $updates = '';
        foreach ($datos as $clave => $valor) {
            if ($valor === null || $valor === '') {
                $updates .= "{$clave} = NULL,";
            } else {
                $updates .= "{$clave} = '{$valor}',";
            }
        }

        $sql = "
            UPDATE {$this->tabla}
            SET  {$updates}
                 ip_modi    = '{$this->ip}'
                ,fecha_modi = now()
            WHERE id = '{$id}'
        ";

        $query = new Query($sql);
        return $query->total;
    }

    function get_alumnos_curso($id_curso)
    {
        $query = new Query("
            SELECT p.nombre, p.apellidos, p.email
            FROM   personas p
            JOIN   horarios h  ON h.id_profesor = p.id
            JOIN   modulos  m  ON h.id_modulo   = m.id
            WHERE  m.curso_asignado = '{$id_curso}'
            AND    p.tipo = 'A'
            GROUP BY p.id
            ORDER BY p.apellidos, p.nombre
        ");
        $rows = [];
        while ($r = $query->recuperar()) {
            $rows[] = $r;
        }
        return $rows;
    }
}
