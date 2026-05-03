<?php

    class BBDD{
        private static $instancia = null;

        private mysqli $conexion;
        private array $config;

        private string $host     = '127.0.0.1';
        private int $puerto      = 3306;
        private string $usuario  = 'lanzarote';
        private string $password = 'lanza.pass';
        public  static string $baseDatos = 'cifpzonzamas';

        private function __construct()
        {
            $this->config = require __DIR__ . '/../../config/app.php';

            $this->host = $this->config['db']['host'];
            $this->puerto = (int) $this->config['db']['port'];
            $this->usuario = $this->config['db']['username'];
            $this->password = $this->config['db']['password'];
            self::$baseDatos = $this->config['db']['database'];

            $this->conexion = new mysqli(
                 $this->host
                ,$this->usuario
                ,$this->password
                ,self::$baseDatos
                ,$this->puerto
            );

            if($this->conexion->connect_error){
                die("Error de conexión: " . $this->conexion->connect_error);
            }

            $this->conexion->set_charset($this->config['db']['charset']);
        }

        public static function getInstancia(): BBDD {

            if (self::$instancia == null){
                self::$instancia = new BBDD();
            }

            return self::$instancia;
        }

        public function getConexion(): mysqli {
            return $this->conexion;
        }

        public function __clone(){}
        
    }

    


    #$bbdd::$instancia;