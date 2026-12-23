<?php

declare(strict_types=1);

// creo un array
// $alumno = [
//     'nombre' => 'Juan',
//     'edad' => 25,
//     'email' => 'juan@gmail.com',
//     'saludar' => function () {
//         return "Hola";
//     }
// ];

// // quiero acceder al nombre
// echo $alumno['nombre'];

// // quiero acceder a la funcion
// echo $alumno['saludar'](); // Hola

// function saludar($alumno)
// {
//     return "hola soy {$alumno['nombre']}";
// }
// echo saludar($alumno);


// creo una clase alumno

class Alumno
{
    // creo miembros

    // atributos o propiedades
    public string $nombre = '';
    public int $edad = 0;
    public string $email = '';

    // metodo constructor
    public function __construct(string $nombre = '', int $edad = 0, string $email = '')
    {
        $this->nombre = $nombre;
        $this->edad = $edad;
        $this->email = $email;
    }

    // metodo saludar
    public function saludar()
    {
        return "Hola soy {$this->nombre}";
    }
}

$alumno1 = new Alumno();

$alumno1->nombre = 'Juan';
$alumno1->edad = 25;
$alumno1->email = 'juan@gmail.com';

var_dump($alumno1);
echo $alumno1->nombre;
$propiedad = 'nombre';
echo $alumno1->$propiedad;

echo $alumno1->saludar();

$alumno2 = new Alumno('Pedro', 30, 'pedro@gmail.com');
var_dump($alumno2);
echo $alumno2->nombre;
echo $alumno2->saludar();
