<?php

class RadioButton extends Elemento
{

    function __construct($datos=[])
    {
        parent::__construct($datos);
    }

    function pintar()
    {
        $this->previo_pintar();

        $radios = '';
        if ($this->options) {
            foreach ($this->options as $value => $label) {
                $checked = (string) Campo::val($this->nombre) === (string) $value ? 'checked' : '';
                $radios .= "
                <div class=\"form-check form-check-inline\">
                    <input {$this->disabled} class=\"form-check-input\" type=\"radio\"
                        name=\"{$this->nombre}\" id=\"{$this->nombre}_{$value}\"
                        value=\"{$value}\" {$checked}>
                    <label class=\"form-check-label\" for=\"{$this->nombre}_{$value}\">{$label}</label>
                </div>";
            }
        }

        return "
            {$this->previo_envoltorio}
                {$this->literal_error}
                <div class=\"d-flex flex-wrap gap-2\">{$radios}</div>
            {$this->post_envoltorio}
        ";
    }

    function validar()
    {
        if (empty(Campo::val($this->nombre))) {
            $this->error = True;
            Formulario::$numero_errores++;
        }
    }
}
