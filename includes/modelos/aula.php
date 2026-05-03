<?php

class Aula extends Base
{
    function __construct()
    {
        $this->tabla = 'aulas';
        $this->ip    = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
    }
}
