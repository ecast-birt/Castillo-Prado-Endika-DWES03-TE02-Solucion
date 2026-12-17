<?php

namespace src\core ;
class Router {

    protected $routes = array();
    protected $params = array();


	public function add($route, $params){
		$this->routes[$route] = $params;
	}

	public function getRoutes(){
		return $this->routes;
	}
/*HAcemos el match en el que las rutas dinamicas que se pasan por el front controller 

*/
public function matchRoutes($url){
	$path = trim($url['path'],'/');

	foreach ($this->routes as $route => $params) 
	{
		
		$pattern = str_replace(['{id}', '/'], ['([0-9]+)', '\/'],$route);//str replace reemplaza ciestar cadenas de caracteres por otras, va a usar una expresion regular para reemplazar {id} pr un numero de 1 al 9
		$pattern = '/^'.$pattern.'$/';

		//ahora hago una funcion para ver si la url encaja con el patron que le hemso dado.Este patron nos valdra para cualquiern patron que tenmos en el index.
	
		if(preg_match($pattern,$url['path'])) {
			$this->params=$params; //si la url sigue el patron, metemos los parametros en params
			return true;
		}
	}
	return false;

}


/*miramos si hace match y hacemos la gestion de saber si la url esta dada de alta.
*/
	// public function match($url){
	// 	foreach ($this->routes as $route => $params) {

	// 		if ($url['path'] == $route) {

	// 			if ($params['controller'] == $url['controller']	&& $params['action'] == $url['action']) {

	// 				$this->params = $params;
	// 				return true;

	// 			} else {
	// 				return false;
	// 			}

	// 		} else {
	// 			return false;
	// 		}
	// 	}
	// }

	public function getParams(){
		return $this->params;
	}
}