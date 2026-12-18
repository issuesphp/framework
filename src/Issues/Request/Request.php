<?php


namespace Issues\Request;

use App\Config\AppBase;



class Request  
{

	public static function getPost($key = null) {

		if (!empty($_POST[$key])) {

			$val = htmlspecialchars($_POST[$key]);
			
			return $val; 
		}


		// if (isset($_SESSION[$key])) {
		// 	return $_SESSION[$key];
		// }


		return null;
	}

	public static function getGet($key = null) {

		if (!empty($_GET[$key])) {

			$val = htmlspecialchars($_GET[$key]);
			
			return $val; 
		}

		return null;
	}

	public static function getRawInput($key = null) {

		$metodo = $_SERVER['REQUEST_METHOD'];

		if($metodo == "PUT") {

			$request_body = file_get_contents("php://input");

			// $data = array();

			$data = json_decode($request_body, true);

			parse_str($request_body, $data);

			// var_dump($data['role_id']);

			// var_dump($request_body);

			// var_dump($x);

			return $data[$key];
		}

		return null;
	}



}
