<?php

if (Campo::val('modo') == 'ajax')
    define('BOTON_TUTOR', "<button onclick=\"fetchJSON('/tutores/" . Campo::val('oper') . "/" . Campo::val('id') . "?modo=ajax','formulario');return false\" class=\"btn btn-primary\">" . Idioma::lit('enviar' . Campo::val('oper')) . "</button>");
else
    define('BOTON_TUTOR', "<button type=\"submit\" class=\"btn btn-primary\">" . Idioma::lit('enviar' . Campo::val('oper')) . "</button>");


class TutorController
{

    static $nombre, $apellidos, $email, $antiguedad, $oper, $id, $paso;

    static function pintar()
    {
        $contenido = '';

        self::inicializacion_campos();

        switch (Campo::val('oper')) {
            case 'cons':
                $contenido = self::cons();
                break;
            case 'modi':
                $contenido = self::modi();
                break;
            case 'baja':
                $contenido = self::baja();
                break;
            case 'alta':
                $contenido = self::alta();
                break;
            case 'horario':
                $contenido = self::horario();
                break;
            default:
                $contenido = self::listado();
                break;
        }

        if (Campo::val('modo') != 'ajax') {
            $h1cabecera = "<h1>" . Idioma::lit('titulo' . Campo::val('oper')) . " " . Idioma::lit(Campo::val('seccion')) . "</h1>";
        } else {
            $h1cabecera = '';
        }

        return "
        <div class=\"container contenido\">
        <section class=\"page-section tutores\" id=\"tutores\">
            {$h1cabecera}
            {$contenido}
        </section>
        </div>";
    }

    static function inicializacion_campos()
    {
        $anhos = [];
        for ($y = 2018; $y <= 2025; $y++) {
            $anhos[(string) $y] = (string) $y;
        }

        self::$paso       = new Hidden(['nombre' => 'paso']);
        self::$oper       = new Hidden(['nombre' => 'oper']);
        self::$id         = new Hidden(['nombre' => 'id']);
        self::$nombre     = new Text(['nombre' => 'nombre']);
        self::$apellidos  = new Text(['nombre' => 'apellidos']);
        self::$email      = new IEmail(['nombre' => 'email']);
        self::$antiguedad = new RadioButton(['nombre' => 'antiguedad', 'options' => $anhos]);

        Formulario::cargar_elemento(self::$paso);
        Formulario::cargar_elemento(self::$oper);
        Formulario::cargar_elemento(self::$id);
        Formulario::cargar_elemento(self::$nombre);
        Formulario::cargar_elemento(self::$apellidos);
        Formulario::cargar_elemento(self::$email);
        Formulario::cargar_elemento(self::$antiguedad);
    }

    static function formulario($boton_enviar = '', $errores = [], $mensaje_exito = '', $disabled = '')
    {
        Formulario::disabled($disabled);
        Campo::val('paso', '1');
        return Formulario::pintar('/tutores/', $boton_enviar, $mensaje_exito);
    }

    static function sincro_form_bbdd($registro)
    {
        Formulario::sincro_form_bbdd($registro);
    }

    static function cons()
    {
        $tutor    = new Tutor();
        $registro = $tutor->recuperar(Campo::val('id'));
        self::sincro_form_bbdd($registro);
        return self::formulario('', [], '', ' disabled="disabled" ');
    }

    static function baja()
    {
        $boton_enviar  = BOTON_TUTOR;
        $mensaje_exito = '';
        $disabled      = ' disabled="disabled" ';

        if (!Campo::val('paso')) {
            $tutor    = new Tutor();
            $registro = $tutor->recuperar(Campo::val('id'));
            self::sincro_form_bbdd($registro);
        } else {
            $tutor = new Tutor();
            $tutor->eliminar(Campo::val('id'));
            $mensaje_exito = '<p class="alert alert-success">' . Idioma::lit('operacion_exito') . '</p>';
            $boton_enviar  = '';
        }

        return self::formulario($boton_enviar, [], $mensaje_exito, $disabled);
    }

    static function modi()
    {
        $boton_enviar  = BOTON_TUTOR;
        $mensaje_exito = '';
        $disabled      = '';

        if (!Campo::val('paso')) {
            $tutor    = new Tutor();
            $registro = $tutor->recuperar(Campo::val('id'));
            self::sincro_form_bbdd($registro);
        } else {
            $numero_errores = Formulario::validacion();
            if (!$numero_errores) {
                $tutor = new Tutor();
                $tutor->actualizar([
                    'nombre'     => Campo::val('nombre'),
                    'apellidos'  => Campo::val('apellidos'),
                    'email'      => Campo::val('email'),
                    'antiguedad' => Campo::val('antiguedad'),
                ], Campo::val('id'));
                $mensaje_exito = '<p class="alert alert-success">' . Idioma::lit('operacion_exito') . '</p>';
                $disabled      = ' disabled="disabled" ';
                $boton_enviar  = '';
            }
        }

        return self::formulario($boton_enviar, [], $mensaje_exito, $disabled);
    }

    static function alta()
    {
        $boton_enviar  = BOTON_TUTOR;
        $mensaje_exito = '';
        $disabled      = '';

        if (Campo::val('paso')) {
            $numero_errores = Formulario::validacion();
            if (!$numero_errores) {
                $tutor = new Tutor();
                $tutor->insertar([
                    'nombre'     => Campo::val('nombre'),
                    'apellidos'  => Campo::val('apellidos'),
                    'email'      => Campo::val('email'),
                    'antiguedad' => Campo::val('antiguedad'),
                ]);
                $mensaje_exito = '<p class="alert alert-success">' . Idioma::lit('operacion_exito') . '</p>';
                $disabled      = ' disabled="disabled" ';
                $boton_enviar  = '';
            }
        }

        return self::formulario($boton_enviar, [], $mensaje_exito, $disabled);
    }

    static function horario()
    {
        $id = Campo::val('id');

        $query = new Query("
            SELECT DISTINCT
                m.nombre    AS nombre_modulo,
                m.siglas    AS siglas_modulo,
                m.color     AS color_modulo,
                h.dia,
                h.hora_inicio,
                h.hora_fin
            FROM  horarios h
            JOIN  modulos  m ON h.id_modulo   = m.id
            WHERE h.id_profesor = '{$id}'
            ORDER BY h.dia, h.hora_inicio
        ");

        $filas = '';
        while ($r = $query->recuperar()) {
            $dias = ['L' => 'Lunes', 'M' => 'Martes', 'X' => 'Miércoles', 'J' => 'Jueves', 'V' => 'Viernes'];
            $dia_label = isset($dias[$r['dia']]) ? $dias[$r['dia']] : $r['dia'];
            $filas .= "<tr>
                <td>{$dia_label}</td>
                <td>" . substr($r['hora_inicio'], 0, 5) . " - " . substr($r['hora_fin'], 0, 5) . "</td>
                <td><span class=\"badge\" style=\"background:{$r['color_modulo']}\">{$r['siglas_modulo']}</span></td>
                <td>{$r['nombre_modulo']}</td>
            </tr>";
        }

        if (!$filas) {
            $filas = '<tr><td colspan="4" class="text-center text-muted">Sin módulos asignados</td></tr>';
        }

        return "
            <table class=\"table table-sm\">
            <thead>
                <tr>
                    <th>Día</th>
                    <th>Horario</th>
                    <th>Siglas</th>
                    <th>Módulo</th>
                </tr>
            </thead>
            <tbody>{$filas}</tbody>
            </table>";
    }

    static function listado()
    {
        $tutor          = new Tutor();
        $datos_consulta = $tutor->get_rows([]);

        $listado = '';
        foreach ($datos_consulta as $registro) {
            $antig = isset($registro['antiguedad']) ? $registro['antiguedad'] : '-';
            $botonera = "
                <a onclick=\"fetchJSON('/tutores/cons/{$registro['id']}?modo=ajax')\" data-bs-toggle=\"modal\" data-bs-target=\"#ventanaModal\" class=\"btn btn-secondary btn-sm\"><i class=\"bi bi-search\"></i></a>
                <a onclick=\"fetchJSON('/tutores/modi/{$registro['id']}?modo=ajax')\" data-bs-toggle=\"modal\" data-bs-target=\"#ventanaModal\" class=\"btn btn-primary btn-sm\"><i class=\"bi bi-pencil-square\"></i></a>
                <a href=\"/tutores/baja/{$registro['id']}\" class=\"btn btn-danger btn-sm\"><i class=\"bi bi-trash\"></i></a>
                <a onclick=\"fetchJSON('/tutores/horario/{$registro['id']}?modo=ajax')\" data-bs-toggle=\"modal\" data-bs-target=\"#ventanaModal\" class=\"btn btn-info btn-sm\"><i class=\"bi bi-calendar3\"></i> " . Idioma::lit('horario') . "</a>
            ";
            $listado .= "
                <tr>
                    <th style=\"white-space:nowrap\" scope=\"row\">{$botonera}</th>
                    <td>{$registro['nombre']}</td>
                    <td>{$registro['apellidos']}</td>
                    <td>{$registro['email']}</td>
                    <td>{$antig}</td>
                </tr>";
        }

        return "
            <table class=\"table table-striped\">
            <thead>
                <tr>
                    <th scope=\"col\">#</th>
                    <th scope=\"col\">Nombre</th>
                    <th scope=\"col\">Apellidos</th>
                    <th scope=\"col\">E-mail</th>
                    <th scope=\"col\">" . Idioma::lit('antiguedad') . "</th>
                </tr>
            </thead>
            <tbody>{$listado}</tbody>
            </table>
            <a href=\"/tutores/alta\" class=\"btn btn-primary\"><i class=\"bi bi-file-earmark-plus\"></i> Alta tutor</a>";
    }
}
