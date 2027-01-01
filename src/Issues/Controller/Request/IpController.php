<?php

namespace Issues\Controller\Request;


class IpController 
{

 function __construct()
 {
  ini_set('display_errors', 1);
  ini_set('display_startup_errors', 1);

  error_reporting(E_ALL);

}  


public function output($result)
{   

 echo $result;  

}

public function outputArray($result)
{   

 print_r($result);

}

public function outputDump($result)
{   

 var_dump($result);

}

public function json($result)
{ 
  

  header('Content-type: application/json; charset=utf-8');

  echo json_encode($result);  

}
  // public function view($fileName,array $params = null)
public function view($fileName, $params = null)
{

  // $result = shell_exec('php resources/views/'.$fileName.'.php');

   // $data = serialize($params);

   // $data = implode(", ", $params);

   // $data = join(" | ", $params);

 $data = json_encode($params);

 $result = shell_exec('php resources/views/'.$fileName.'.php params='.$data);


   // $result = shell_exec('php app/Http/Displays/'.$ccontrollerName.'/'.$mmethodName.'.php params='.$params);  

    // $result = shell_exec('php resources/views/welcome.php');   

 echo $result;  

} 

public function redirectGo($ccontrollerName,$mmethodName)
{ 

  $mayusfirstLetter = ucfirst($ccontrollerName);


  $controllerFile = 'app/Http/Controllers/'.$mayusfirstLetter.'Controller'.'.php';

  if (file_exists($controllerFile)) {


    $rutaControlador = "\\App\\Http\\Controllers\\" . ucfirst($ccontrollerName) . "Controller";

// Instancias exactamente como querías, pasando el parámetro
    $welcome = new $rutaControlador();

// Llamas al método index()
      // $welcome->index();

    $welcome->$mmethodName();

    exit;

  }    


  // $mayusfirstLetter = ucfirst($ccontrollerName);


  // $result = 'app/Http/Controllers/'.$mayusfirstLetter.'Controller'.'/'.$mmethodName.'.php';  

  // // $result = shell_exec('php app/Http/Controllers/'.$ccontrollerName.'/'.$mmethodName.'.php');

  // echo $result;  

 // 301 Moved Permanently
// header("Location: /foo.php",TRUE,301);

// // 302 Found
// header("Location: /foo.php",TRUE,302);
// header("Location: /foo.php");

// // 303 See Other
// header("Location: /foo.php",TRUE,303);

// // 307 Temporary Redirect
// header("Location: /foo.php",TRUE,307);

// header("Location: /foo.php",TRUE,301);

// header("Location:https://www.mclibre.org/consultar/php/lecciones/php-cabeceras.html");



  // echo $result;

}    

}

// $main = new MainController();
// $controller = new Controller();
// var_dump($user);
// var_dump($controller);
// exit;
// $user->index('Apple', 'Red');
// $main->output('test');
// $main->output();
