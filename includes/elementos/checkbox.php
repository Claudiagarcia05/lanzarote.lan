<?php

class Checkbox extends Elemento
{

    function __construct($datos=[])
    {
        $datos['type']     = 'checkbox';
        $datos['esqueleto'] = false;
        parent::__construct($datos);
    }

    function pintar()
    {
        $checked  = Campo::val($this->nombre) ? 'checked' : '';
        $disabled = $this->disabled ? 'disabled' : '';

        return "
            <div class=\"mb-3 form-check\">
                <input class=\"form-check-input\" type=\"checkbox\"
                    name=\"{$this->nombre}\" id=\"id{$this->nombre}\"
                    value=\"1\" {$checked} {$disabled}>
                <label class=\"form-check-label\" for=\"id{$this->nombre}\">
                    " . Idioma::lit($this->nombre) . "
                </label>
            </div>
        ";
    }

    function validar()
    {
        $this->error = false;
    }
}
