<?php

namespace Issues\Display\Routes;

// function routeResp($ccontrollerName , $mmethodName ) {


// 	$result = shell_exec('php app/Http/Displays/'.$ccontrollerName.'/'.$mmethodName.'.php');


// 	echo $result;	


// }

use App\Config\AppBase;

class Route 
{


	public static function get($ccontrollerName , $mmethodName, $urlEnd ,$segmentGet,$param1 = null,$param2 = null,$param3 = null) {

		// echo $param1;

		// exit;

		// $display = self::getDisplay($ccontrollerName , $mmethodName, $urlEnd ,$segmentGet,$param1 = null,$param2 = null,$param3 = null);

		$display = self::getDisplay($ccontrollerName , $mmethodName, $urlEnd ,$segmentGet,$param1 = null,$param2 = null,$param3 = null);

		// self::options($routeNumber,$ccontrollerName , $mmethodName, $urlEnd ,$segmentGet,$param1 = null,$param2 = null,$param3 = null);

	}

	// public static function get1($routeNumber,$ccontrollerName , $mmethodName, $urlEnd ,$segmentGet,$param1 = null,$param2 = null,$param3 = null) {

	// 	// $display = self::getDisplay($ccontrollerName , $mmethodName, $urlEnd ,$segmentGet,$param1 = null,$param2 = null,$param3 = null);

	// 	self::options($routeNumber,$ccontrollerName , $mmethodName, $urlEnd ,$segmentGet,$param1 = null,$param2 = null,$param3 = null);

	// }

	// public static function options($routeNumber,$ccontrollerName , $mmethodName, $urlEnd ,$segmentGet,$param1 = null,$param2 = null,$param3 = null) {


	// 	switch ($routeNumber) {
	// 		case 1:			
	// 		// echo json_encode("admin");

	// 		$display = self::getDisplay($ccontrollerName , $mmethodName, $urlEnd ,$segmentGet,$param1 = null,$param2 = null,$param3 = null);

	// 		redirect(base_url('dashboard'));		
	// 		break;		
	// 		case 2:	

	// 		$display = self::getDisplay($ccontrollerName , $mmethodName, $urlEnd ,$segmentGet,$param1 = null,$param2 = null,$param3 = null);	

	// 		break;					
	// 	}



	// }

	public static function posttest($ccontrollerName , $mmethodName, $urlEnd ,$segmentGet,$param1 = null,$param2 = null,$param3 = null) {

		$display = self::getDisplayPost($ccontrollerName , $mmethodName, $urlEnd ,$segmentGet,$param1 = null,$param2 = null,$param3 = null);		

	}

	public static function getDisplay($ccontrollerName , $mmethodName, $urlEnd ,$segmentGet,$param1 = null,$param2 = null,$param3 = null) {

		// echo $routeNumber;

		echo $param1;

		exit;

		// header("HTTP/1.1 201 Created");

		// echo http_response_code(201);

		// exit;

		// if ($_SERVER["REQUEST_METHOD"] !== "GET") {

		// 	header("HTTP/1.1 405 Method Not Allowed");

		// 	echo "Method Not Allowed";

		// 	exit;
		// }



	// if ($routeNumber = 3 && $urlEnd == $segmentGet) {
		if ($urlEnd == $segmentGet) {
		// if ($mmethodName == $urlEnd && $urlEnd == $segmentGet) {

			if ($_SERVER["REQUEST_METHOD"] !== "GET") {

				header("HTTP/1.1 405 Method Not Allowed");

				echo "Method Not Allowed";

				exit;
			}

			$mayusfirstLetter = ucfirst($ccontrollerName);


			$controllerFile = 'app/Http/Controllers/'.$mayusfirstLetter.'Controller'.'.php';

			$displayFile = 'app/Http/Displays/'.$ccontrollerName.'/'.$mmethodName.'.php';	

			switch (file_exists($controllerFile)&&file_exists($displayFile) && $param1 !=null && $param2 !=null && $param3 !=null) {
				// case 0:			
				// echo "falso 3 parans";



				// break;		
				case 1 :

				$params = array(
					"param1" => $param1,
					"param2" => $param2,
					"param3" => $param3          
				);

				$data = json_encode($params);

				$result = shell_exec('php app/Http/Displays/'.$ccontrollerName.'/'.$mmethodName.'.php param1='.$data);


				echo $result;
				exit;		
				break;					
			}

			//end 3 params

			switch (file_exists($controllerFile)&&file_exists($displayFile) && $param1 !=null && $param2 !=null) {
				// case 0:			
				// echo "falso 2 parans";



				// break;		
				case 1 :

				$params = array(
					"param1" => $param1,
					"param2" => $param2       
				);

				$data = json_encode($params);

				$result = shell_exec('php app/Http/Displays/'.$ccontrollerName.'/'.$mmethodName.'.php param1='.$data);	

				echo $result;
				exit;	
				break;					
			}

			//end 2 params

			switch (file_exists($controllerFile)&&file_exists($displayFile) && $param1 !=null) {
				// case 0:			
				// echo "falso 1 parans";



				// break;		
				case 1 :

				$result = shell_exec('php app/Http/Displays/'.$ccontrollerName.'/'.$mmethodName.'.php param1='.$param1);				

				echo $result;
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

	public static function getDisplayPost($ccontrollerName , $mmethodName, $urlEnd ,$segmentGet,$param1 = null,$param2 = null,$param3 = null) {

		// echo $routeNumber;

		// exit;



	// if ($routeNumber = 3 && $urlEnd == $segmentGet) {
		if ($urlEnd == $segmentGet) {
		// if ($mmethodName == $urlEnd && $urlEnd == $segmentGet) {

			$mayusfirstLetter = ucfirst($ccontrollerName);


			$controllerFile = 'app/Http/Controllers/'.$mayusfirstLetter.'Controller'.'.php';

			$displayFile = 'app/Http/Displays/'.$ccontrollerName.'/'.$mmethodName.'.php';	

			switch (file_exists($controllerFile)&&file_exists($displayFile) && $param1 !=null && $param2 !=null && $param3 !=null) {
				// case 0:			
				// echo "falso 3 parans";



				// break;		
				case 1 :

				$params = array(
					"param1" => $param1,
					"param2" => $param2,
					"param3" => $param3          
				);

				$data = json_encode($params);

				$result = shell_exec('php app/Http/Displays/'.$ccontrollerName.'/'.$mmethodName.'.php param1='.$data);


				echo $result;
				exit;		
				break;					
			}

			//end 3 params

			switch (file_exists($controllerFile)&&file_exists($displayFile) && $param1 !=null && $param2 !=null) {
				// case 0:			
				// echo "falso 2 parans";



				// break;		
				case 1 :

				$params = array(
					"param1" => $param1,
					"param2" => $param2       
				);

				$data = json_encode($params);

				$result = shell_exec('php app/Http/Displays/'.$ccontrollerName.'/'.$mmethodName.'.php param1='.$data);	

				echo $result;
				exit;	
				break;					
			}

			//end 2 params

			switch (file_exists($controllerFile)&&file_exists($displayFile) && $param1 !=null) {
				// case 0:			
				// echo "falso 1 parans";



				// break;		
				case 1 :

				$result = shell_exec('php app/Http/Displays/'.$ccontrollerName.'/'.$mmethodName.'.php param1='.$param1);				

				echo $result;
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

	public static function post($ccontrollerName , $mmethodName, $urlEnd ,$segmentGet,$param1 = null) {

		// cuarto parametro
		// print_r($segmentGet);

		// print_r($param1);

		// echo "aqui";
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


			$controllerFile = 'app/Http/Controllers/'.$mayusfirstLetter.'Controller'.'.php';



			$displayFile = 'app/Http/Displays/'.$ccontrollerName.'/'.$mmethodName.'.php';


			if (file_exists($controllerFile)&&file_exists($displayFile) && $param1 !=null) {

			// echo "aqui";

				// $param = escapeshellarg($param1);

				$data = json_encode($param1);

				$result = shell_exec('php app/Http/Displays/'.$ccontrollerName.'/'.$mmethodName.'.php param1='.$data);

				echo $result;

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

	public static function put($ccontrollerName , $mmethodName, $urlEnd ,$segmentGet,$param1 = null,$param2 = null,$param3 = null) {		


		if ($urlEnd == $segmentGet) {

			if ($_SERVER["REQUEST_METHOD"] !== "PUT") {

				header("HTTP/1.1 405 Method Not Allowed");

				echo "Method Not Allowed";

				exit;
			}

			header("HTTP/1.1 204 No Content");



			$mayusfirstLetter = ucfirst($ccontrollerName);


			$controllerFile = 'app/Http/Controllers/'.$mayusfirstLetter.'Controller'.'.php';



			$displayFile = 'app/Http/Displays/'.$ccontrollerName.'/'.$mmethodName.'.php';

			if (file_exists($controllerFile)&&file_exists($displayFile) && $param1 !=null && $param2 !=null) {

			// echo "aqui";

				// $param = escapeshellarg($param1);

				

				$params = array(
					"param1" => $param1,
					"param2" => $param2					        
				);

				$data = json_encode($params);

				$result = shell_exec('php app/Http/Displays/'.$ccontrollerName.'/'.$mmethodName.'.php param1='.$data);

				echo $result;

				exit;
			// return $result; 	

			}


			if (file_exists($controllerFile)&&file_exists($displayFile) && $param1 !=null) {

			// echo "aqui";

				// $param = escapeshellarg($param1);



				$data = json_encode($param1);

				$result = shell_exec('php app/Http/Displays/'.$ccontrollerName.'/'.$mmethodName.'.php param1='.$data);

				echo $result;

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

	public static function delete($ccontrollerName , $mmethodName, $urlEnd ,$segmentGet,$param1 = null,$param2 = null,$param3 = null) {

		$display = self::deleteDisplay($ccontrollerName , $mmethodName, $urlEnd ,$segmentGet,$param1 = null,$param2 = null,$param3 = null);
		

	}

	public static function deleteDisplay($ccontrollerName , $mmethodName, $urlEnd ,$segmentGet,$param1 = null,$param2 = null,$param3 = null) {

		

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


			$controllerFile = 'app/Http/Controllers/'.$mayusfirstLetter.'Controller'.'.php';

			$displayFile = 'app/Http/Displays/'.$ccontrollerName.'/'.$mmethodName.'.php';	

			switch (file_exists($controllerFile)&&file_exists($displayFile) && $param1 !=null && $param2 !=null && $param3 !=null) {
				// case 0:			
				// echo "falso 3 parans";



				// break;		
				case 1 :

				$params = array(
					"param1" => $param1,
					"param2" => $param2,
					"param3" => $param3          
				);

				$data = json_encode($params);

				$result = shell_exec('php app/Http/Displays/'.$ccontrollerName.'/'.$mmethodName.'.php param1='.$data);


				echo $result;
				exit;		
				break;					
			}

			//end 3 params

			switch (file_exists($controllerFile)&&file_exists($displayFile) && $param1 !=null && $param2 !=null) {
				// case 0:			
				// echo "falso 2 parans";



				// break;		
				case 1 :

				$params = array(
					"param1" => $param1,
					"param2" => $param2       
				);

				$data = json_encode($params);

				$result = shell_exec('php app/Http/Displays/'.$ccontrollerName.'/'.$mmethodName.'.php param1='.$data);	

				echo $result;
				exit;	
				break;					
			}

			//end 2 params

			switch (file_exists($controllerFile)&&file_exists($displayFile) && $param1 !=null) {
				// case 0:			
				// echo "falso 1 parans";



				// break;		
				case 1 :

				$result = shell_exec('php app/Http/Displays/'.$ccontrollerName.'/'.$mmethodName.'.php param1='.$param1);				

				echo $result;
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



