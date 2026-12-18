<?php

namespace src\app\controllers;
<<<<<<< HEAD
class Collection {

    function __construct() {
        
    }
    //2nuevo programo los metodos que hemos hecho en el indx
    //luego vamos al reouter a refianr los match
    // GET
    function getAll() {
        echo "Hola desde el metodo getAllPosts() de POST Controller <br>";
    }

    function getById($id) {
        echo "Hola desde el metodo getPostById(" . $id . ") de POST Controller <br>";
        echo "El ID del post es " . $id . "<br>";
    }

    // POST
    public function post($data) { //el data sera un json que le mandare como parametro
        echo "Hola desde el metodo createPost() de POST Controller <br>";
        echo "Los datos del POST son " . json_encode($data) . "<br>"; // los datos que recibo los devuelvo como un json para que luego puefa trabajar con ellos
    }

    // PUT
    public function put($id, $data) {
        echo "Hola desde el metodo updatePost() de POST Controller <br>";
        echo "El ID del post es " . $id . "<br>";
        echo "Los datos del POST son " . json_encode($data) . "<br>"; //devuelvo los datos que he usado en json
    }

    // DELETE
    public function delete($id) {
        echo "Hola desde el metodo deletePost() de POST Controller <br>";
        echo "El ID del post es " . $id . "<br>";
=======

use src\app\models\ApiReply;
use src\app\models\CollectModel;
class Collection {

    

    function __construct() {
   
    }

    public function getAll():void {
        //creamos una coleccion, leemos el csv y damos una respuesta
        $coleccion = new CollectModel();
        $datos = $coleccion->leerCSV();

        $reply = new ApiReply('success',200,'cikeccuib obtenida correctamente',$datos);
        echo $reply->toJson();
        // echo "Hola desde el metodo getAllPosts() de POST Controller <br>";
    }


    public function getById(int $id): void {
    
        $coleccion = new CollectModel();
        $datos = $coleccion->leerCSV();

        foreach ($datos as $item) {
            if ((int)$item['id'] === $id) {
                $reply = new ApiReply('success', 200, 'Elemento encontrado', $item);
                echo $reply->toJson();
                return;
            }
        }

        $reply = new ApiReply('error', 404, "No se encontró el elemento con ID $id");
        echo $reply->toJson();
        
        // echo "Hola desde el metodo getPostById(" . $id . ") de POST Controller <br>";
        // echo "El ID del post es " . $id . "<br>";
    }

    // POST
 
    public function post(?array $data): void
    {
        if (empty($data)) {
            echo (new ApiReply('error', 400, 'Datos JSON inválidos o vacíos'))->toJson();
            return;
        }

        $model = new CollectModel();
        $datos = $model->leerCSV();
        $ids = array_column($datos, 'id');
        $nuevoId = empty($ids) ? 1 : max(array_map('intval', $ids)) + 1;

        $nuevo = [
            'id'       => $nuevoId,
            'nombre'   => $data['nombre'] ?? '',
            'tamanio'  => $data['tamanio'] ?? 0,
            'posesion' => is_array($data['posesion'] ?? null) ? implode('|', $data['posesion']) : ($data['posesion'] ?? ''),
            'fechaIn'  => $data['fechaIn'] ?? '',
            'fechaFin' => $data['fechaFin'] ?? ''
        ];

        $model->escribirCSV($nuevo);
        echo (new ApiReply('success', 201, 'Elemento creado', $nuevo))->toJson();
    
    //     echo "Hola desde el metodo createPost() de POST Controller <br>";
    //     echo "Los datos del POST son " . json_encode($data) . "<br>"; // los datos que recibo los devuelvo como un json para que luego puefa trabajar con ellos
    }

    // PUT
    public function put(int $id, ?array $data): void
    {
        if (empty($data)) {
            echo (new ApiReply('error', 400, 'Datos JSON inválidos o vacíos'))->toJson();
            return;
        }

        $model = new CollectModel();
        $datos = $model->leerCSV();
        $actualizado = null;

        foreach ($datos as &$item) {
            if ((int)$item['id'] === $id) {
                $item['nombre']   = $data['nombre'] ?? $item['nombre'];
                $item['tamanio']  = $data['tamanio'] ?? $item['tamanio'];
                $item['posesion'] = is_array($data['posesion'] ?? null) ? implode('|', $data['posesion']) : ($data['posesion'] ?? $item['posesion']);
                $item['fechaIn']  = $data['fechaIn'] ?? $item['fechaIn'];
                $item['fechaFin'] = $data['fechaFin'] ?? $item['fechaFin'];

                $actualizado = $item;
                break;
            }
        }
        unset($item);

        if ($actualizado === null) {
            echo (new ApiReply('error', 404, "No se encontró el elemento con ID $id"))->toJson();
            return;
        }

        $model->guardarTodo($datos);
        echo (new ApiReply('success', 200, 'Elemento actualizado', $actualizado))->toJson();
    
        // echo "Hola desde el metodo updatePost() de POST Controller <br>";
        // echo "El ID del post es " . $id . "<br>";
        // echo "Los datos del POST son " . json_encode($data) . "<br>"; //devuelvo los datos que he usado en json
    }

    // DELETE

    public function delete(int $id): void     {
        $model = new CollectModel();
        $datos = $model->leerCSV();
        $filtrados = array_values(array_filter($datos, fn($item) => (int)$item['id'] !== $id));

        if (count($filtrados) === count($datos)) {
            echo (new ApiReply('error', 404, "No se encontró el elemento con ID $id"))->toJson();
            return;
        }

        $model->guardarTodo($filtrados);
        echo (new ApiReply('success', 204, "Elemento con ID $id eliminado"))->toJson();
    

        // $reply = new ApiReply('success', 204, "Elemento con ID $id eliminado correctamente");
        // echo $reply->toJson();
    
        // echo "Hola desde el metodo deletePost() de POST Controller <br>";
        // echo "El ID del post es " . $id . "<br>";
>>>>>>> desarrollo
    }
}