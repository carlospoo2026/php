<?php

declare(strict_types=1);
/*$alumno = [
    "nombre" => "Juan",
    "edad" => 25,
    "email" => "juan@ejemplo.com"
];


echo $alumno["nombre"];
echo $alumno["edad"];
echo $alumno["email"];
*/

//creamos una clase alumno

class Alumno
{

    public string $nombre = '';
    public int $edad = 0;
    public string $email = '';
    public function __construct(string $nombre = '', int $edad = 0, string $email = '')
    {
        $this->nombre = $nombre;
        $this->edad = $edad;
        $this->email = $email;
    }
    public function saludar()
    {
        return "hola soy {$this->nombre}";
    }
}
$alumno1 = new Alumno();
$alumno1->nombre = 'juan';
$alumno1->edad = 25;
$alumno1->email = 'juan@gmail.com';


echo $alumno1->nombre;
echo $alumno1->saludar();
echo $alumno1->edad;
echo $alumno1->email;
