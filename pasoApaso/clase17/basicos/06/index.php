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

$agenda = [
    new Contacto("Lucía", "Pérez", "lucia@correo.es"),
    new Contacto("Marcos", "Gil", "marcos@correo.es"),
    new Contacto("Irene", "Ruiz", "irene@correo.es"),
    new Contacto("Pablo", "Gil", "pablo@correo.es")
];
array_map(function ($contacto) {
    echo $contacto->nombre . " " . $contacto->apellido . " - " . $contacto->email . "<br>";
}, $agenda);

$filtrado = array_filter($agenda, function ($contacto) {
    return $contacto->apellido === "Gil";
});

array_map(function ($contacto) {
    echo $contacto->nombre . " " . $contacto->apellido .   "<br>";
}, $filtrado);
