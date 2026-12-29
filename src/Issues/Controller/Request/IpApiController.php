<?php

namespace Issues\Controller\Request;


class IpApiController 
{

	function __construct()
	{
		ini_set('display_errors', 1);
		ini_set('display_startup_errors', 1);

		error_reporting(E_ALL);

	}  


	public function json($result)
	{ 

		header('Content-type: application/json; charset=utf-8');  

		echo json_encode($result); 

	}



}

