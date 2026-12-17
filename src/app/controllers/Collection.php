<?php

namespace src\app\controllers;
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
    }
}