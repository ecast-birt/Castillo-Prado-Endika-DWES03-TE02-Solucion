<?php

require_once __DIR__ . '/../vendor/autoload.php';

use src\core\Router ; 
use src\app\controllers\Collection ;


// echo 'Kaixo desde MVC! esto es una API! <br>';

//1 paso - recibimos la url desde php que s la introducida
$url = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);

// Quita el prefijo de XAMPP en local (en Docker/Render no hace nada porque no existe)
$url = str_replace('/DWES03_TE02/src', '', $url);

//echo 'URL = ' . $url . '<br>';

//añadimso las rutas en el router.
$router = new Router();

$router->add('/public/collection/get', array(
    'controller' => 'Collection',
    'action'     => 'getAll'
));

$router->add('/public/collection/get/{id}', array(
    'controller' => 'Collection',
    'action'     => 'getById'
));

//a traves del metodo post crearos un post
$router->add('/public/collection/post', array(
    'controller' => 'Collection',
    'action'     => 'post'
));

//actulizamos un post y le tenemos que pasara por parametro el id a modificar.
$router->add('/public/collection/update/{id}', array(
    'controller' => 'Collection',
    'action'     => 'put'
));

//Eliminar un objeto y le pasamos por parametro el id a eliminar
$router->add('/public/collection/delete/{id}', array(
    'controller' => 'Collection',
    'action'     => 'delete'
));


//creamso el front controller
//Vamso a dividir la cadena url en apramentros separados por /
$urlParams = explode('/', $url);

//Creamos la variable url arrray para saber el http,path,controller y action (-> router)
$urlArray = array(
    'HTTP'       => $_SERVER['REQUEST_METHOD'],
    'path'       => $url,
    'controller' => '',
    'action'     => '',
    'params'     => ''
);

//validacion de datos recibidor por la url
if (!empty($urlParams[2])) {
    $urlArray['controller'] = ucwords($urlParams[2]);

    if (!empty($urlParams[3])) {
        $urlArray['action'] = $urlParams[3];

        if (!empty($urlParams[4])) {
            $urlArray['params'] = $urlParams[4];
        }

    } else {
        $urlArray['action'] = 'index';
    }

}else{
    $urlArray['controller'] = 'Home';
    $urlArray['action'] = 'index';
}



$method = $_SERVER['REQUEST_METHOD']; // con esto sacamso el metodo que usamso en el http

//vamso a definir un aray de parametro s qeu sera el array de prametros que le pasaremso a la funcion que llamaremos, que en funcion al metodo http
//que recibamos por url definimos unos parametros u otros, porque las funciones pueden recibir diferentesapapramentrso
$params =[];

if ($method === 'GET') {
    $params[]=intval($urlArray['params']); //recibimos por la url cual sera el id utilizado, el int val convierte un valor a entero, el '??' es para que si no encuentra un id haga un null;
} elseif ($method === 'POST') {
    //vamso a querer meter datos, porlo que hay que mandatle datos
    $json = file_get_contents('php://input'); //esta funcion file get content hay que indicar que recibir, la estructura es de php.Este en un contexto web, nos vale para coger lo que entra en el body de la solcitus
    $params[]=json_decode($json,true); //a nostors en el body nos llega un json y lo que vamso a quere hacer va a ser deserializar el json para convertirlo en un array asociativo. Vamso, convertirlo en un array asociativo.
                                        //al hacer asi el $params[]= dinamicamente estamos añadiendo un valor en fucion del ultimo valor

//en la siguietn  funcion le vamso a decir que dependiendo del id que tenemso(como el del get) nos modifique la info recibida en el body de la solicitud
} elseif ($method === 'PUT') {
    $id = intval($urlArray['params'])??null ; //cogemso el id, si no lo hay hace null
    $json = file_get_contents('php://input'); //cogemos la info del body de la soiicitus
    $params[]=$id;
    $params[]=json_decode($json,true);

} elseif ($method === 'DELETE') {
    $params[]=intval($urlArray['params']); //solo rcibe el id del metodo a borrar

}

//creamos el controdor y metodo dinamicamente.Vamos a llamar a uno de los metodos del controlador de manetra dinamica, anteshaciamos new controles y llamamos a la accion, pero ahora en funcion del metodo del hhtp llaamremos una funcion 
// u otra y recibira paramenteros o no.
//Hay que hacer ua nueva estructuta iterativa if else




    // $controller = $router->getParams()['controller'];
    // $action     = $router->getParams()['action'];
    // $controles = new $controller();

    // if(method_exists($controller,$action)){ 
    //     $resp = call_user_func_array([$controller,$action],$params); 

    // }else{
    //     echo "El metodo no existe";

    // }
    if ($router->matchRoutes($urlArray)) {
    $routeParams = $router->getParams();
    $controllerName = 'src\\app\\controllers\\' . $routeParams['controller'];
    $action = $routeParams['action'];

    $controllerObj = new $controllerName();

    //intentamso que devuelva u 404 en json si no existe ruta valida

    if (method_exists($controllerObj, $action)) {
        call_user_func_array([$controllerObj, $action], $params);
    } else {
        http_response_code(404);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'status'  => 'error',
            'code'    => 404,
            'message' => "El método '$action' no existe en '$controllerName'"
        ], JSON_UNESCAPED_UNICODE);
        
    }
} else {
    http_response_code(404);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'status'  => 'error',
        'code'    => 404,
        'message' => 'Ruta no encontrada'
    ], JSON_UNESCAPED_UNICODE);
}