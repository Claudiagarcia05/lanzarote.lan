<?php


class Idioma
{
    private static $instancia = null;

    public static $lit = array();


    private function __construct($idioma='ES')
    {
        $ruta_lang = __DIR__ . '/../lang/es.txt';
        $descriptor = fopen($ruta_lang,'r');
        if($descriptor)
        {
    
            while ($linea = fgets($descriptor))
            {
                $linea = trim($linea);

                $partes_linea = explode(':', $linea, 2);

                self::$lit[$partes_linea[0]] = $partes_linea[1] ?? '';
              
            }

            fclose($descriptor);
        }

        
    }


    public static function getInstancia(): Idioma {

        if (self::$instancia == null){
            self::$instancia = new Idioma();
        }

        return self::$instancia;
    }

    static function lit($campo)
    {
        self::getInstancia();
        return self::$lit[$campo] ?? '';
    }

    public function __clone(){}



}