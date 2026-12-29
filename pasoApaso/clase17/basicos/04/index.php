<?php

class Contacto
{

    public string $nombre = '';
    public string $apellido = '';
    public string $email = '';
    public string $telefono = '';

    public function __construct(string $nombre = '', string $apellido = '', string $email = '', string $telefono = '')
    {
        $this->nombre = $nombre;
        $this->apellido = $apellido;
        $this->email = $email;
        $this->telefono = $telefono;
    }
}
$contacto = new Contacto();
$contacto->nombre = 'juan';
$contacto->apellido = 'perez';
$contacto->email = 'juan@gmail.com';
$contacto->telefono = '';

echo $contacto->nombre . '<br>';
echo $contacto->apellido . '<br>';
echo $contacto->email . '<br>';
echo ($contacto->telefono != '') ? $contacto->telefono : 'No tiene telefono' . '<br>';
