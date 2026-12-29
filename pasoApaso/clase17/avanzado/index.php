<?php
include 'views/formulario.php';

class Contacto
{
    public $nombre = '';
    public $apellido = '';
    public $email = '';
    public $telefono = '';

    public function __construct($nombre = '', $apellido = '', $email = '', $telefono = '')
    {
        $this->nombre = $nombre;
        $this->apellido = $apellido;
        $this->email = $email;
        $this->telefono = $telefono;
    }
}

session_start();

if (!isset($_SESSION['agenda'])) {
    $_SESSION['agenda'] = [];
}

if (isset($_GET['enviar'])) {
    $contacto = new Contacto(
        $_GET['nombre'],
        $_GET['apellido'],
        $_GET['email'],
        $_GET['telefono']
    );
    $_SESSION['agenda'][] = $contacto;
}

array_map(function ($contacto) {
    echo $contacto->nombre . " " . $contacto->apellido . " - " . $contacto->email . "<br>";
}, $_SESSION['agenda']);

$contactosFiltrados = array_filter($_SESSION['agenda'], function ($contacto) {
    return $contacto->email === 'juan.perez@gmail.com';
});
