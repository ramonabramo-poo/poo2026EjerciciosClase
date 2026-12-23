<?php


/**
 * Obtiene el controlador y la acción a partir de la URL
 * index.php/controlador/accion[/extra1/extra2][?clave=valor&clave2=valor2]
 * 
 * @param string $controladorDefecto Controlador por defecto
 * @param string $accionDefecto Acción por defecto
 * @return array Array con el controlador, la acción y los parámetros
 */

function obtenerControladorAccion(
    ?string $url = null,
    string $controladorDefecto = 'inicio',
    string $accionDefecto = 'index'
): array {
    // si no se pasa la url, se usa la url actual
    // ejemplo: pasoApaso/01/index.php/usuarios/editar/5?pagina=2&nombre=juan
    $url ??= $_SERVER['REQUEST_URI'];

    $resultado = [
        'controlador' => $controladorDefecto,
        'accion' => $accionDefecto,
        'parametros' => [],
        'get' => [],
    ];

    // separamos la url de la query string
    // partes['path'] contiene la ruta '/pasoApaso/01/index.php/usuarios/editar/5'
    // partes['query'] contiene la query string 'pagina=2&nombre=juan'
    $partes = parse_url($url);

    // obtenemos la ruta (path)
    $ruta = $partes['path'] ?? '';

    // convertimos la query string en un array asociativo
    // ?pagina=2&nombre=juan
    // $resultado['get'] = ['pagina' => '2', 'nombre' => 'juan']
    if (!empty($partes['query'])) {
        // lo que viene después del ? se parsea en un array asociativo
        parse_str($partes['query'], $resultado['get']);
    }

    $posicion = strpos($ruta, 'index.php');
    if ($posicion === false) {
        return $resultado;
    }

    // nos quedamos con lo que hay deras de index.php
    $ruta = substr($ruta, $posicion + strlen('index.php'));


    // dividimos la ruta en partes
    $segmentos = array_values(array_filter(explode('/', $ruta), 'strlen'));

    $resultado['controlador'] = $segmentos[0] ?? $controladorDefecto;
    $resultado['accion'] = $segmentos[1] ?? $accionDefecto;
    $resultado['parametros'] = array_slice($segmentos, 2);

    return $resultado;
}


/**
 * Obtiene el controlador y la acción a partir de la URL
 * archivo.php/controlador/accion[/extra1/extra2][?clave=valor&clave2=valor2]
 * 
 * @param string $controladorDefecto Controlador por defecto
 * @param string $accionDefecto Acción por defecto
 * @return array Array con el controlador, la acción y los parámetros
 */

function obtenerControladorAccion1(
    ?string $url = null,
    string $controladorDefecto = 'inicio',
    string $accionDefecto = 'index'
): array {
    // si no se pasa la url, se usa la url actual
    // ejemplo: pasoApaso/01/index.php/usuarios/editar/5?pagina=2&nombre=juan
    $url ??= $_SERVER['REQUEST_URI'];

    $resultado = [
        'controlador' => $controladorDefecto,
        'accion' => $accionDefecto,
        'parametros' => [],
        'get' => [],
    ];

    // separamos la url de la query string
    // partes['path'] contiene la ruta '/pasoApaso/01/index.php/usuarios/editar/5'
    // partes['query'] contiene la query string 'pagina=2&nombre=juan'
    $partes = parse_url($url);

    // obtenemos la ruta (path)
    $ruta = $partes['path'] ?? '';

    // convertimos la query string en un array asociativo
    // ?pagina=2&nombre=juan
    // $resultado['get'] = ['pagina' => '2', 'nombre' => 'juan']
    if (!empty($partes['query'])) {
        // lo que viene después del ? se parsea en un array asociativo
        parse_str($partes['query'], $resultado['get']);
    }

    $posicion = strpos($ruta, '.php');
    if ($posicion === false) {
        return $resultado;
    }

    // nos quedamos con lo que hay deras de index.php
    $ruta = substr($ruta, $posicion + strlen('.php'));


    // dividimos la ruta en partes
    $segmentos = array_values(array_filter(explode('/', $ruta), 'strlen'));

    $resultado['controlador'] = $segmentos[0] ?? $controladorDefecto;
    $resultado['accion'] = $segmentos[1] ?? $accionDefecto;
    $resultado['parametros'] = array_slice($segmentos, 2);

    return $resultado;
}
