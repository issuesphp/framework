<?php

namespace Issues\Display\Routes;

use App\Config\AppBase;

class RouteApi 
{	


	public static function get($ccontrollerName , $mmethodName, $urlEnd ,$segmentGet,$param1 = null,$param2 = null,$param3 = null) {

		// print_r($param1);

		// // echo "aqui";
		// exit;

		$mayusfirstLetter = ucfirst($ccontrollerName);


		$controllerFile = 'app/Http/Controllers/Api/'.$mayusfirstLetter.'Controller'.'.php';

		// $displayFile = 'app/Http/Displays/'.$ccontrollerName.'/'.$mmethodName.'.php';	

		if (file_exists($controllerFile) && $param1 !=null && $param2 !=null && $param3 !=null) {
			
			$display = self::getDisplay3($ccontrollerName , $mmethodName, $urlEnd ,$segmentGet,$param1,$param2,$param3);
		}

		if (file_exists($controllerFile) && $param1 !=null && $param2 !=null) {
			
			$display = self::getDisplay2($ccontrollerName , $mmethodName, $urlEnd ,$segmentGet,$param1,$param2);
		}

		if (file_exists($controllerFile) && $param1 !=null) {
			
			$display = self::getDisplay1($ccontrollerName , $mmethodName, $urlEnd ,$segmentGet,$param1);
		}

		if (file_exists($controllerFile)) {
			
			$display = self::getDisplay($ccontrollerName , $mmethodName, $urlEnd ,$segmentGet);
		}

		
		

	}

	public static function getDisplay3($ccontrollerName , $mmethodName, $urlEnd ,$segmentGet,$param1,$param2,$param3) {

		 // echo $param1;

		 // exit;

		

	// if ($routeNumber = 3 && $urlEnd == $segmentGet) {
		if ($urlEnd == $segmentGet) {
		// if ($mmethodName == $urlEnd && $urlEnd == $segmentGet) {

			if ($_SERVER["REQUEST_METHOD"] !== "GET") {

				header("HTTP/1.1 405 Method Not Allowed");

				echo "Method Not Allowed";

				exit;
			}

			$rutaControlador = "\\App\\Http\\Controllers\\Api\\" . ucfirst($ccontrollerName) . "Controller";

// Instancias exactamente como querías, pasando el parámetro
			$welcome = new $rutaControlador();

// Llamas al método index()
			// $welcome->index();

			$welcome->$mmethodName($param1,$param2,$param3);

			exit;

			// $params = array(
			// 	"param1" => $param1,
			// 	"param2" => $param2,
			// 	"param3" => $param3         
			// );

			// $data = json_encode($params);

			// $result = shell_exec('php app/Http/Displays/'.$ccontrollerName.'/'.$mmethodName.'.php param1='.$data);	

			// echo $result;
			// exit;	


		// end segnment
		}


		// $result = shell_exec('php resources/views/errors/error_404'.$fileName.'.php');

		if (AppBase::APP_DEBUG == 1) {
			

			header("HTTP/1.1 404 Not Found");

			// $result = shell_exec('php resources/views/errors/error_404'.'.php');

			// echo $result;

		}



	}	

	public static function getDisplay2($ccontrollerName , $mmethodName, $urlEnd ,$segmentGet,$param1,$param2) {

		 // echo $param1;

		 // exit;

		

	// if ($routeNumber = 3 && $urlEnd == $segmentGet) {
		if ($urlEnd == $segmentGet) {
		// if ($mmethodName == $urlEnd && $urlEnd == $segmentGet) {

			if ($_SERVER["REQUEST_METHOD"] !== "GET") {

				header("HTTP/1.1 405 Method Not Allowed");

				echo "Method Not Allowed";

				exit;
			}

			$rutaControlador = "\\App\\Http\\Controllers\\Api\\" . ucfirst($ccontrollerName) . "Controller";

// Instancias exactamente como querías, pasando el parámetro
			$welcome = new $rutaControlador();

// Llamas al método index()
			// $welcome->index();

			$welcome->$mmethodName($param1,$param2);

			exit;	

			// $params = array(
			// 	"param1" => $param1,
			// 	"param2" => $param2       
			// );

			// $data = json_encode($params);

			// $result = shell_exec('php app/Http/Displays/'.$ccontrollerName.'/'.$mmethodName.'.php param1='.$data);	

			// echo $result;
			// exit;	


		// end segnment
		}


		// $result = shell_exec('php resources/views/errors/error_404'.$fileName.'.php');

		if (AppBase::APP_DEBUG == 1) {
			

			header("HTTP/1.1 404 Not Found");

			// $result = shell_exec('php resources/views/errors/error_404'.'.php');

			// echo $result;

		}



	}	

	public static function getDisplay1($ccontrollerName , $mmethodName, $urlEnd ,$segmentGet,$param1) {

		 // echo $param1;

		 // exit;

		

	// if ($routeNumber = 3 && $urlEnd == $segmentGet) {
		if ($urlEnd == $segmentGet) {
		// if ($mmethodName == $urlEnd && $urlEnd == $segmentGet) {

			if ($_SERVER["REQUEST_METHOD"] !== "GET") {

				header("HTTP/1.1 405 Method Not Allowed");

				echo "Method Not Allowed";

				exit;
			}

			header("HTTP/1.1 200 OK");

			// echo $param1;
			

			// echo "con params";

			// exit;

			// $p1 = json_encode($param1);

			$rutaControlador = "\\App\\Http\\Controllers\\Api\\" . ucfirst($ccontrollerName) . "Controller";

// Instancias exactamente como querías, pasando el parámetro
			$welcome = new $rutaControlador();

// Llamas al método index()
			// $welcome->index();

			$welcome->$mmethodName($param1);

			exit;	

			// $result = shell_exec('php app/Http/Displays/'.$ccontrollerName.'/'.$mmethodName.'.php param1='.$data);				

			// echo $result;
			// exit;		


		// end segnment
		}


		// $result = shell_exec('php resources/views/errors/error_404'.$fileName.'.php');

		if (AppBase::APP_DEBUG == 1) {
			

			header("HTTP/1.1 404 Not Found");

			// $result = shell_exec('php resources/views/errors/error_404'.'.php');

			// echo $result;

		}



	}	


	public static function getDisplay($ccontrollerName , $mmethodName, $urlEnd ,$segmentGet) {		
		// echo "aqui";

		// exit;

	// if ($routeNumber = 3 && $urlEnd == $segmentGet) {
		if ($urlEnd == $segmentGet) {
		// if ($mmethodName == $urlEnd && $urlEnd == $segmentGet) {

			if ($_SERVER["REQUEST_METHOD"] !== "GET") {

				header("HTTP/1.1 405 Method Not Allowed");

				echo "Method Not Allowed";

				exit;
			}

			// echo "sin params";

			// exit;

			// $result = shell_exec('php app/Http/Displays/'.$ccontrollerName.'/'.$mmethodName.'.php');
			// echo $result;


			// $welcome = new \App\Http\Controllers\WelcomeController();

			// $welcome = new "\\App\\Http\\Controllers\\Api\\" . $ccontrollerName . "Controller";

			// // $welcome = new \App\Http\Controllers\.$ccontrollerName.Controller();			

			// // echo $welcome->index();

			// $welcome = new \App\Http\Controllers\WelcomeController();

			// $welcome->index();

			// print_r($welcome->index());

			// Concatenas el namespace con tu variable
			$rutaControlador = "\\App\\Http\\Controllers\\Api\\" . ucfirst($ccontrollerName) . "Controller";

// Instancias exactamente como querías, pasando el parámetro
			$welcome = new $rutaControlador();

// Llamas al método index()
			// $welcome->index();

			// $mmethodName = 'index';

			$welcome->$mmethodName();

			exit;	


		// end segnment
		}


		// $result = shell_exec('php resources/views/errors/error_404'.$fileName.'.php');

		if (AppBase::APP_DEBUG == 1) {
			

			header("HTTP/1.1 404 Not Found");

			// $result = shell_exec('php resources/views/errors/error_404'.'.php');

			// echo $result;

		}		 

	}

	

	public static function post($ccontrollerName , $mmethodName, $urlEnd ,$segmentGet,$param1 = null) {

		// cuarto parametro
		// print_r($segmentGet);

		// print_r($param1);

		// // echo "aqui";
		// exit;

		// if ($_SERVER["REQUEST_METHOD"] !== "POST") {

		// 	header("HTTP/1.1 405 Method Not Allowed");

		// 	echo "Method Not Allowed";

		// 	exit;
		// }

		// header("HTTP/1.1 201 Created");


		if ($urlEnd == $segmentGet) {

			if ($_SERVER["REQUEST_METHOD"] !== "POST") {

				header("HTTP/1.1 405 Method Not Allowed");

				echo "Method Not Allowed";

				exit;
			}

			header("HTTP/1.1 201 Created");



			$mayusfirstLetter = ucfirst($ccontrollerName);


			$controllerFile = 'app/Http/Controllers/Api/'.$mayusfirstLetter.'Controller'.'.php';



			// $displayFile = 'app/Http/Displays/'.$ccontrollerName.'/'.$mmethodName.'.php';


			// if (file_exists($controllerFile) && $param1 !=null) {
			if (file_exists($controllerFile)) {

		// 		if ($_SERVER['REQUEST_METHOD'] === 'POST') {
		// 			foreach ($_POST as $clave => $valor) {
        // // $clave contiene el atributo 'name' del input
        // // $valor contiene lo que el usuario escribió o seleccionó
		// 				echo "Campo: " . htmlspecialchars($clave) . " - Valor: " . htmlspecialchars($valor) . "<br>";
		// 			}
		// 		}

		// 		exit;

			// echo "aqui";

				// $param = escapeshellarg($param1);

				// $data = json_encode($param1);

				// $result = shell_exec('php app/Http/Displays/'.$ccontrollerName.'/'.$mmethodName.'.php param1='.$data);

				// echo $result;

				// exit;

				$rutaControlador = "\\App\\Http\\Controllers\\Api\\" . ucfirst($ccontrollerName) . "Controller";

// Instancias exactamente como querías, pasando el parámetro
				$welcome = new $rutaControlador();

// Llamas al método index()
			// $welcome->index();

				$welcome->$mmethodName();

					// $welcome->$mmethodName($param1);

				exit;
			// return $result; 	

			}


		}else {
		// $result = shell_exec('php resources/views/errors/error_404.php');
			// header("HTTP/1.1 404 Not Found");

		}

		if (AppBase::APP_DEBUG == 1) {


			header("HTTP/1.1 404 Not Found");

			// $result = shell_exec('php resources/views/errors/error_404'.'.php');

			// echo $result;

		}



	}

	public static function putold($ccontrollerName , $mmethodName, $urlEnd ,$segmentGet,$param1 = null) {		


		if ($urlEnd == $segmentGet) {

			if ($_SERVER["REQUEST_METHOD"] !== "PUT") {

				header("HTTP/1.1 405 Method Not Allowed");

				echo "Method Not Allowed";

				exit;
			}

			header("HTTP/1.1 204 No Content");



			$mayusfirstLetter = ucfirst($ccontrollerName);


			$controllerFile = 'app/Http/Controllers/Api/'.$mayusfirstLetter.'Controller'.'.php';



			// $displayFile = 'app/Http/Displays/'.$ccontrollerName.'/'.$mmethodName.'.php';



			if (file_exists($controllerFile) && $param1 !=null) {

			// echo "aqui";

				// $param = escapeshellarg($param1);

				$rutaControlador = "\\App\\Http\\Controllers\\Api\\" . ucfirst($ccontrollerName) . "Controller";

// Instancias exactamente como querías, pasando el parámetro
				$welcome = new $rutaControlador();

// Llamas al método index()
			// $welcome->index();

				$welcome->$mmethodName($param1);

				exit;



				// $data = json_encode($param1);

				// $result = shell_exec('php app/Http/Displays/'.$ccontrollerName.'/'.$mmethodName.'.php param1='.$data);

				// echo $result;

				// exit;
			// return $result; 	

			}


		}else {
		// $result = shell_exec('php resources/views/errors/error_404.php');
			// header("HTTP/1.1 404 Not Found");

		}

		if (AppBase::APP_DEBUG == 1) {


			header("HTTP/1.1 404 Not Found");

			// $result = shell_exec('php resources/views/errors/error_404'.'.php');

			// echo $result;

		}



	}

	public static function delete($ccontrollerName , $mmethodName, $urlEnd ,$segmentGet,$param1 = null,$param2 = null,$param3 = null) {

		$display = self::deleteDisplay1($ccontrollerName , $mmethodName, $urlEnd ,$segmentGet,$param1);


	}

	public static function deleteDisplay1($ccontrollerName , $mmethodName, $urlEnd ,$segmentGet,$param1) {



	// if ($routeNumber = 3 && $urlEnd == $segmentGet) {
		if ($urlEnd == $segmentGet) {
		// if ($mmethodName == $urlEnd && $urlEnd == $segmentGet) {

			if ($_SERVER["REQUEST_METHOD"] !== "DELETE") {

				header("HTTP/1.1 405 Method Not Allowed");

				echo "Method Not Allowed";

				exit;
			}

			header("HTTP/1.1 204 No Content");

			$mayusfirstLetter = ucfirst($ccontrollerName);


			$controllerFile = 'app/Http/Controllers/Api/'.$mayusfirstLetter.'Controller'.'.php';

			// $displayFile = 'app/Http/Displays/'.$ccontrollerName.'/'.$mmethodName.'.php';	

			switch (file_exists($controllerFile) && $param1 !=null && $param2 !=null && $param3 !=null) {
				// case 0:			
				// echo "falso 3 parans";



				// break;		
				case 1 :

				// $params = array(
				// 	"param1" => $param1,
				// 	"param2" => $param2,
				// 	"param3" => $param3          
				// );

				// $data = json_encode($params);

				// $result = shell_exec('php app/Http/Displays/'.$ccontrollerName.'/'.$mmethodName.'.php param1='.$data);


				// echo $result;
				// exit;

				$rutaControlador = "\\App\\Http\\Controllers\\Api\\" . ucfirst($ccontrollerName) . "Controller";

// Instancias exactamente como querías, pasando el parámetro
				$welcome = new $rutaControlador();

// Llamas al método index()
			// $welcome->index();

				$welcome->$mmethodName($param1,$param2,$param3);

				exit;		
				break;					
			}

			//end 3 params

			switch (file_exists($controllerFile) && $param1 !=null && $param2 !=null) {
				// case 0:			
				// echo "falso 2 parans";



				// break;		
				case 1 :

				// $params = array(
				// 	"param1" => $param1,
				// 	"param2" => $param2       
				// );

				// $data = json_encode($params);

				// $result = shell_exec('php app/Http/Displays/'.$ccontrollerName.'/'.$mmethodName.'.php param1='.$data);	

				// echo $result;
				// exit;	

				$rutaControlador = "\\App\\Http\\Controllers\\Api\\" . ucfirst($ccontrollerName) . "Controller";

// Instancias exactamente como querías, pasando el parámetro
				$welcome = new $rutaControlador();

// Llamas al método index()
			// $welcome->index();

				$welcome->$mmethodName($param1,$param2);

				exit;
				break;					
			}

			//end 2 params

			switch (file_exists($controllerFile) && $param1 !=null) {
				// case 0:			
				// echo "falso 1 parans";



				// break;		
				case 1 :

				// $result = shell_exec('php app/Http/Displays/'.$ccontrollerName.'/'.$mmethodName.'.php param1='.$param1);				

				// echo $result;
				// exit;

				$rutaControlador = "\\App\\Http\\Controllers\\Api\\" . ucfirst($ccontrollerName) . "Controller";

// Instancias exactamente como querías, pasando el parámetro
				$welcome = new $rutaControlador();

// Llamas al método index()
			// $welcome->index();

				$welcome->$mmethodName($param1);

				exit;	
				break;					
			}

			//end 1 params

			switch (file_exists($controllerFile)&&file_exists($displayFile)) {
				// case 0:			
				// echo "falso 0 parans";



				// break;		
				case 1 :

				$result = shell_exec('php app/Http/Displays/'.$ccontrollerName.'/'.$mmethodName.'.php');
				echo $result;

				exit;	
				break;					
			}

		// end segnment
		}


		// $result = shell_exec('php resources/views/errors/error_404'.$fileName.'.php');

		if (AppBase::APP_DEBUG == 1) {


			header("HTTP/1.1 404 Not Found");

			// $result = shell_exec('php resources/views/errors/error_404'.'.php');

			// echo $result;

		}

		// $result = shell_exec('php resources/views/errors/error_404'.'.php');

		// echo $result;	

		// header("HTTP/1.1 404 Not Found");	 

	}

	public static function put($ccontrollerName , $mmethodName, $urlEnd ,$segmentGet,$param1 = null,$param2 = null,$param3 = null) {

		$display = self::putDisplay1($ccontrollerName , $mmethodName, $urlEnd ,$segmentGet,$param1);


	}

	public static function putDisplay1($ccontrollerName , $mmethodName, $urlEnd ,$segmentGet,$param1) {



	// if ($routeNumber = 3 && $urlEnd == $segmentGet) {
		if ($urlEnd == $segmentGet) {
		// if ($mmethodName == $urlEnd && $urlEnd == $segmentGet) {

			if ($_SERVER["REQUEST_METHOD"] !== "PUT") {

				header("HTTP/1.1 405 Method Not Allowed");

				echo "Method Not Allowed";

				exit;
			}

			header("HTTP/1.1 204 No Content");

			$mayusfirstLetter = ucfirst($ccontrollerName);


			$controllerFile = 'app/Http/Controllers/Api/'.$mayusfirstLetter.'Controller'.'.php';

			// $displayFile = 'app/Http/Displays/'.$ccontrollerName.'/'.$mmethodName.'.php';	

			switch (file_exists($controllerFile) && $param1 !=null && $param2 !=null && $param3 !=null) {
				// case 0:			
				// echo "falso 3 parans";



				// break;		
				case 1 :

				// $params = array(
				// 	"param1" => $param1,
				// 	"param2" => $param2,
				// 	"param3" => $param3          
				// );

				// $data = json_encode($params);

				// $result = shell_exec('php app/Http/Displays/'.$ccontrollerName.'/'.$mmethodName.'.php param1='.$data);


				// echo $result;
				// exit;

				$rutaControlador = "\\App\\Http\\Controllers\\Api\\" . ucfirst($ccontrollerName) . "Controller";

// Instancias exactamente como querías, pasando el parámetro
				$welcome = new $rutaControlador();

// Llamas al método index()
			// $welcome->index();

				$welcome->$mmethodName($param1,$param2,$param3);

				exit;		
				break;					
			}

			//end 3 params

			switch (file_exists($controllerFile) && $param1 !=null && $param2 !=null) {
				// case 0:			
				// echo "falso 2 parans";



				// break;		
				case 1 :

				// $params = array(
				// 	"param1" => $param1,
				// 	"param2" => $param2       
				// );

				// $data = json_encode($params);

				// $result = shell_exec('php app/Http/Displays/'.$ccontrollerName.'/'.$mmethodName.'.php param1='.$data);	

				// echo $result;
				// exit;	

				$rutaControlador = "\\App\\Http\\Controllers\\Api\\" . ucfirst($ccontrollerName) . "Controller";

// Instancias exactamente como querías, pasando el parámetro
				$welcome = new $rutaControlador();

// Llamas al método index()
			// $welcome->index();

				$welcome->$mmethodName($param1,$param2);

				exit;
				break;					
			}

			//end 2 params

			switch (file_exists($controllerFile) && $param1 !=null) {
				// case 0:			
				// echo "falso 1 parans";



				// break;		
				case 1 :

				// $result = shell_exec('php app/Http/Displays/'.$ccontrollerName.'/'.$mmethodName.'.php param1='.$param1);				

				// echo $result;
				// exit;

				$rutaControlador = "\\App\\Http\\Controllers\\Api\\" . ucfirst($ccontrollerName) . "Controller";

// Instancias exactamente como querías, pasando el parámetro
				$welcome = new $rutaControlador();

// Llamas al método index()
			// $welcome->index();

				$welcome->$mmethodName($param1);

				exit;	
				break;					
			}

			//end 1 params

			// switch (file_exists($controllerFile)&&file_exists($displayFile)) {
			// 	// case 0:			
			// 	// echo "falso 0 parans";



			// 	// break;		
			// 	case 1 :

			// 	$result = shell_exec('php app/Http/Displays/'.$ccontrollerName.'/'.$mmethodName.'.php');
			// 	echo $result;

			// 	exit;	
			// 	break;					
			// }

		// end segnment
		}


		// $result = shell_exec('php resources/views/errors/error_404'.$fileName.'.php');

		if (AppBase::APP_DEBUG == 1) {


			header("HTTP/1.1 404 Not Found");

			// $result = shell_exec('php resources/views/errors/error_404'.'.php');

			// echo $result;

		}

		// $result = shell_exec('php resources/views/errors/error_404'.'.php');

		// echo $result;	

		// header("HTTP/1.1 404 Not Found");	 

	}

	public static function init() {

		$result = shell_exec('php app/Http/Displays/welcome/index.php');

		echo $result;


	}

	public static function initApi() {

		$result = shell_exec('php app/Http/Displays/welcome/api.php');

		echo $result;


	}

	public static function test() {	

		echo "test";


	}

	public static function otro2() {	

		echo "test2";


	}

	public function test2() {	

		echo "test2";


	}

}



