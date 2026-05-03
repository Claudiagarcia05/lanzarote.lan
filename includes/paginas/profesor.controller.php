<?php

if (Campo::val('modo') == 'ajax')
    define('BOTON_PROFESOR', "<button onclick=\"fetchJSON('/profesores/" . Campo::val('oper') . "/" . Campo::val('id') . "?modo=ajax','formulario');return false\" class=\"btn btn-primary\">" . Idioma::lit('enviar' . Campo::val('oper')) . "</button>");
else
    define('BOTON_PROFESOR', "<button type=\"submit\" class=\"btn btn-primary\">" . Idioma::lit('enviar' . Campo::val('oper')) . "</button>");


class ProfesorController
{

    static $nombre, $apellidos, $email, $oper, $id, $paso;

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
            case 'alumnos':
                $contenido = self::alumnos();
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
        <section class=\"page-section profesores\" id=\"profesores\">
            {$h1cabecera}
            {$contenido}
        </section>
        </div>";
    }

    static function inicializacion_campos()
    {
        self::$paso      = new Hidden(['nombre' => 'paso']);
        self::$oper      = new Hidden(['nombre' => 'oper']);
        self::$id        = new Hidden(['nombre' => 'id']);
        self::$nombre    = new Text(['nombre' => 'nombre']);
        self::$apellidos = new Text(['nombre' => 'apellidos']);
        self::$email     = new IEmail(['nombre' => 'email']);

        Formulario::cargar_elemento(self::$paso);
        Formulario::cargar_elemento(self::$oper);
        Formulario::cargar_elemento(self::$id);
        Formulario::cargar_elemento(self::$nombre);
        Formulario::cargar_elemento(self::$apellidos);
        Formulario::cargar_elemento(self::$email);
    }

    static function formulario($boton_enviar = '', $errores = [], $mensaje_exito = '', $disabled = '')
    {
        Formulario::disabled($disabled);
        Campo::val('paso', '1');

        // Renderizar elementos base
        $contenido_base = '';
        foreach (Formulario::$elementos as $elem) {
            $contenido_base .= $elem->pintar();
        }

        // Checkbox es_tutor
        $checked_tutor   = Campo::val('es_tutor') ? 'checked' : '';
        $display_curso   = Campo::val('es_tutor') ? 'block' : 'none';
        $disabled_attr   = strpos($disabled, 'disabled') !== false ? 'disabled' : '';

        // Select de cursos
        $cursos  = (new Curso())->cargar();
        $options = '<option value="">' . Idioma::lit('placeholderid_curso') . '</option>';
        foreach ($cursos as $cid => $clabel) {
            $selected = (string) Campo::val('id_curso') === (string) $cid ? 'selected' : '';
            $options .= "<option value=\"{$cid}\" {$selected}>{$clabel}</option>";
        }

        $label_es_tutor = Idioma::lit('es_tutor');
        $label_id_curso = Idioma::lit('id_curso');

        return "
            {$mensaje_exito}
            <form id=\"formGeneral\" action=\"/profesores/\" method=\"POST\">
                {$contenido_base}
                <div class=\"mb-3 form-check\">
                    <input class=\"form-check-input\" type=\"checkbox\"
                        name=\"es_tutor\" id=\"ides_tutor\" value=\"1\"
                        {$checked_tutor} {$disabled_attr}>
                    <label class=\"form-check-label\" for=\"ides_tutor\">{$label_es_tutor}</label>
                </div>
                <div class=\"mb-3\" id=\"bloque_id_curso\" style=\"display:{$display_curso}\">
                    <label class=\"form-label\" for=\"idid_curso\">{$label_id_curso}</label>
                    <select class=\"form-select\" id=\"idid_curso\" name=\"id_curso\" {$disabled_attr}>
                        {$options}
                    </select>
                </div>
                {$boton_enviar}
            </form>";
    }

    static function sincro_form_bbdd($registro)
    {
        Formulario::sincro_form_bbdd($registro);
    }

    static function cons()
    {
        $persona  = new Persona();
        $registro = $persona->recuperar(Campo::val('id'));
        self::sincro_form_bbdd($registro);
        return self::formulario('', [], '', ' disabled="disabled" ');
    }

    static function baja()
    {
        $boton_enviar  = BOTON_PROFESOR;
        $mensaje_exito = '';
        $disabled      = ' disabled="disabled" ';

        if (!Campo::val('paso')) {
            $persona  = new Persona();
            $registro = $persona->recuperar(Campo::val('id'));
            self::sincro_form_bbdd($registro);
        } else {
            $persona = new Persona();
            $persona->eliminar(Campo::val('id'));
            $mensaje_exito = '<p class="alert alert-success">' . Idioma::lit('operacion_exito') . '</p>';
            $boton_enviar  = '';
        }

        return self::formulario($boton_enviar, [], $mensaje_exito, $disabled);
    }

    static function modi()
    {
        $boton_enviar  = BOTON_PROFESOR;
        $mensaje_exito = '';
        $disabled      = '';

        if (!Campo::val('paso')) {
            $persona  = new Persona();
            $registro = $persona->recuperar(Campo::val('id'));
            self::sincro_form_bbdd($registro);
        } else {
            $numero_errores = Formulario::validacion();
            if (!$numero_errores) {
                $persona  = new Persona();
                $es_tutor = Campo::val('es_tutor') ? 1 : 0;
                $id_curso = $es_tutor ? Campo::val('id_curso') : null;
                $persona->actualizar([
                    'nombre'    => Campo::val('nombre'),
                    'apellidos' => Campo::val('apellidos'),
                    'email'     => Campo::val('email'),
                    'es_tutor'  => $es_tutor,
                    'id_curso'  => $id_curso,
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
        $boton_enviar  = BOTON_PROFESOR;
        $mensaje_exito = '';
        $disabled      = '';

        if (Campo::val('paso')) {
            $numero_errores = Formulario::validacion();
            if (!$numero_errores) {
                $persona  = new Persona();
                $es_tutor = Campo::val('es_tutor') ? 1 : 0;
                $id_curso = $es_tutor ? Campo::val('id_curso') : null;
                $persona->insertar([
                    'nombre'    => Campo::val('nombre'),
                    'apellidos' => Campo::val('apellidos'),
                    'email'     => Campo::val('email'),
                    'es_tutor'  => $es_tutor,
                    'id_curso'  => $id_curso,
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
            JOIN  modulos  m ON h.id_modulo = m.id
            WHERE h.id_profesor = '{$id}'
            ORDER BY h.dia, h.hora_inicio
        ");

        $dias = ['L' => 'Lunes', 'M' => 'Martes', 'X' => 'Miércoles', 'J' => 'Jueves', 'V' => 'Viernes'];
        $filas = '';
        while ($r = $query->recuperar()) {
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
                    <th>Día</th><th>Horario</th><th>Siglas</th><th>Módulo</th>
                </tr>
            </thead>
            <tbody>{$filas}</tbody>
            </table>";
    }

    static function alumnos()
    {
        $id      = Campo::val('id');
        $persona = new Persona();
        $prof    = $persona->recuperar($id);

        if (!$prof || !$prof['es_tutor'] || !$prof['id_curso']) {
            return '<p class="alert alert-warning">Este profesor no tiene curso de tutoría asignado.</p>';
        }

        $alumnos = $persona->get_alumnos_curso($prof['id_curso']);

        $filas = '';
        foreach ($alumnos as $a) {
            $filas .= "<tr><td>{$a['nombre']}</td><td>{$a['apellidos']}</td><td>{$a['email']}</td></tr>";
        }

        if (!$filas) {
            $filas = '<tr><td colspan="3" class="text-center text-muted">Sin alumnos en el grupo.</td></tr>';
        }

        return "
            <table class=\"table table-sm\">
            <thead>
                <tr><th>Nombre</th><th>Apellidos</th><th>E-mail</th></tr>
            </thead>
            <tbody>{$filas}</tbody>
            </table>";
    }

    static function listado()
    {
        $persona        = new Persona();
        $datos_consulta = $persona->get_rows([]);

        $listado = '';
        foreach ($datos_consulta as $registro) {
            $es_tutor_badge = $registro['es_tutor']
                ? '<span class="badge bg-success">' . Idioma::lit('es_tutor') . '</span>'
                : '';

            $btn_alumnos = ($registro['es_tutor'] && $registro['id_curso'])
                ? "<a onclick=\"fetchJSON('/profesores/alumnos/{$registro['id']}?modo=ajax')\" data-bs-toggle=\"modal\" data-bs-target=\"#ventanaModal\" class=\"btn btn-warning btn-sm\"><i class=\"bi bi-people\"></i></a>"
                : '';

            $botonera = "
                <a onclick=\"fetchJSON('/profesores/cons/{$registro['id']}?modo=ajax')\" data-bs-toggle=\"modal\" data-bs-target=\"#ventanaModal\" class=\"btn btn-secondary btn-sm\"><i class=\"bi bi-search\"></i></a>
                <a onclick=\"fetchJSON('/profesores/modi/{$registro['id']}?modo=ajax')\" data-bs-toggle=\"modal\" data-bs-target=\"#ventanaModal\" class=\"btn btn-primary btn-sm\"><i class=\"bi bi-pencil-square\"></i></a>
                <a href=\"/profesores/baja/{$registro['id']}\" class=\"btn btn-danger btn-sm\"><i class=\"bi bi-trash\"></i></a>
                <a onclick=\"fetchJSON('/profesores/horario/{$registro['id']}?modo=ajax')\" data-bs-toggle=\"modal\" data-bs-target=\"#ventanaModal\" class=\"btn btn-info btn-sm\"><i class=\"bi bi-calendar3\"></i></a>
                {$btn_alumnos}
            ";
            $listado .= "
                <tr>
                    <th style=\"white-space:nowrap\" scope=\"row\">{$botonera}</th>
                    <td>{$registro['nombre']}</td>
                    <td>{$registro['apellidos']}</td>
                    <td>{$registro['email']}</td>
                    <td>{$es_tutor_badge}</td>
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
                    <th scope=\"col\">" . Idioma::lit('es_tutor') . "</th>
                </tr>
            </thead>
            <tbody>{$listado}</tbody>
            </table>
            <a href=\"/profesores/alta\" class=\"btn btn-primary\"><i class=\"bi bi-file-earmark-plus\"></i> Alta profesor</a>";
    }
}
