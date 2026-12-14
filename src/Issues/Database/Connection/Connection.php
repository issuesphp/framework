<?php

namespace Issues\Database\Connection;

use App\Config\Database;

use PDO;


class Connection  
{	 

	
	public static function getpdo() 
	{

		$servername = DATABASE::DB_HOST;
		$dbname = DATABASE::DB_DATABASE;
		$username = DATABASE::DB_USERNAME;
		$password = DATABASE::DB_PASSWORD;		

		try {
			$connec = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);

			$connec->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

			return $connec;	

		} catch(PDOException $e) {
			echo "Connection failed: " . $e->getMessage();
		}	


	}



}
