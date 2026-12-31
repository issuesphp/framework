<?php

namespace Issues\Model;

use Issues\Model\ConnectionInterface;

// require __DIR__ . '../../../config/Database.php';

// require __DIR__ . '../../../config/App.php';

// include 'ConnectionInterface.php';

use App\Config\Database;

use PDO;


class IpModel implements ConnectionInterface  
{

	public $conn;


	function __construct()
	{
		// ini_set('display_errors', 1);
		// ini_set('display_startup_errors', 1);

		// error_reporting(E_ALL);

		// return $this->getDebug(APP_STATE);		

	}		

	public static function chosenAll($tableName,$dbNumber = null)
	{ 

		

		$conn = self::getConnection($dbNumber);

		$sql = "SELECT * FROM ".$tableName;		


		$result = $conn->query($sql);


		// Process the result set
		if ($result->rowCount() > 0) {

			// $row = $result->fetch();

			// $row = $result->setFetchMode(PDO::FETCH_NUM);

			// $row = $result->fetchAll();

			$row = $result->fetchAll(PDO::FETCH_ASSOC);

			// return $result->setFetchMode(PDO::FETCH_NUM);

			return $row;

		} else {

			// echo "0 results";

		}	



	}

	public static function chosenOne($tableName, $id,$dbNumber = null)
	{ 

		$conn = self::getConnection($dbNumber);

		
		$sql = "SELECT * FROM ".$tableName." WHERE id=:id";


		$result = $conn->prepare($sql);

		// $result->execute(
		// 	[$email
		// 	]);
		
		$result->execute(
			['id' => $id
		]);

		// $result = $conn->query($sql);
		

		if ($result->rowCount() > 0) {

			// $row = $result->fetch();

			$row = $result->fetch(\PDO::FETCH_OBJ);

			return $row;

		} else {

			// echo "0 results";
			
		}



	}

	public static function chosenOrLost($tableName, $id,$dbNumber = null)
	{ 		



		$conn = self::getConnection($dbNumber);

		$sql = "SELECT * FROM ".$tableName." WHERE id=:id";

		$result = $conn->prepare($sql);

		
		$result->execute(
			['id' => $id
		]);

		// $result = $conn->query($sql);

		// Process the result set
		if ($result->rowCount() > 0) {

			// $row = $result->fetch();

			$row = $result->fetch(\PDO::FETCH_OBJ);

			return $row;

		} else {

			// echo "0 results";
			// header("HTTP/1.1 404 Not Found");
			// $error = shell_exec('php resources/views/errors/error_404_querys.php');
			// echo $error;

			$result = shell_exec('php resources/views/errors/error_404'.'.php');

			echo $result;	
			
		}

	}

	public static function slipk($tableName, $id,$dbNumber = null)
	{ 		



		$conn = self::getConnection($dbNumber);

		$sql = "DELETE FROM ".$tableName." WHERE id=:id";		


		$result = $conn->prepare($sql);		
		
		$result->execute(
			['id' => $id
		]);				

		// $result = $conn->query($sql);

		// if (empty($result)) {

		// 	// echo "0 results";
		// 	header("HTTP/1.1 404 Not Found");
		// 	$error = shell_exec('php resources/views/errors/error_404_querys.php');
		// 	echo $error;

		// } 



	}

	public static function introduce($tableName,$rowData,$dbNumber = null)
	{ 

		// print_r($rowData);

		// // print_r($rowValue[0]);

		// exit;

		$quantityRow = count($rowData);

		$arrKeys = array_keys($rowData);

		$arrSocc = array_values($rowData);

		// print_r($arrSocc);

		// exit;

		// $quantityValue = count($rowValue);

		// echo $quantity;

		// exit;
		$conn = self::getConnection($dbNumber);

		// switch ($quantityRow && $quantityValue) {
		switch ($quantityRow) {
			case 1:

			// 1. Asegúrate de que $tableName y $arrKeys[0] sean seguros (Lista blanca o nombres controlados por ti)
			$sql = "INSERT INTO " . $tableName . " (" . $arrKeys[0] . ") VALUES (?)";

// 2. Preparas la consulta
			$stmt = $conn->prepare($sql);

// 3. Ejecutas pasando el valor real dentro de un array
			$result = $stmt->execute([
				$arrSocc[0]
			]);

			return $result;		

			break;		
			case 2:	

			$sql = "INSERT INTO " . $tableName . " (" . $arrKeys[0] . ", " . $arrKeys[1] . ") 
			VALUES (?, ?)";

			$stmt = $conn->prepare($sql);

			$result = $stmt->execute([
				$arrSocc[0],
				$arrSocc[1]
			]);

			return $result;	

			break;

			case 3:	

			$sql = "INSERT INTO " . $tableName . " (" . $arrKeys[0] . ", " . $arrKeys[1] . ", " . $arrKeys[2] . ") 
			VALUES (?, ?, ?)";

			$stmt = $conn->prepare($sql);

			$result = $stmt->execute([
				$arrSocc[0],
				$arrSocc[1],
				$arrSocc[2]
			]);

			return $result;	

			break;

			case 4:	

			$sql = "INSERT INTO ".$tableName."(".$arrKeys[0].",".$arrKeys[1].",".$arrKeys[2].",".$arrKeys[3].",".$arrKeys[4].",".")"."VALUES"."("."'".$arrSocc[0]."'"."),"."("."'".$arrSocc[1]."'"."),"."("."'".$arrSocc[2]."'"."),"."("."'".$arrSocc[3]."'"."),"."("."'".$arrSocc[4]."'".")";


			$result = $conn->query($sql);

			return $result;	

			break;
			default:

			echo "404";					
		}		



	}

	public static function introduceUser($tableName,$rowData,$dbNumber = null)
	{

		$quantityRow = count($rowData);

		$arrKeys = array_keys($rowData);

		$arrSocc = array_values($rowData);

		$conn = self::getConnection($dbNumber);

		$password = password_hash($arrSocc[2],PASSWORD_BCRYPT);


		// $sql = "SELECT password FROM ".$tableName." WHERE email=:email";

		$sql = "INSERT INTO ".$tableName."(email, username, password, role_id) 
		VALUES (:email, :username, :password, :role_id)";
		
		$result = $conn->prepare($sql);
		
		$result->execute([
			'email' => $arrSocc[0],
			'username' => $arrSocc[1],
			'password' => $password,
			'role_id' => $arrSocc[3]			
		]);

		return $result;





	}

	public static function getUserLogin($tableName,$email, $password,$dbNumber = null)
	{ 

		// print_r($email);

		// exit;

		

		// $conn = IpModel::getConnection();

		$conn = self::getConnection($dbNumber);

		// $sql = "SELECT * FROM users";
		// $sql = "SELECT password FROM USERS"." WHERE email=".$email;
		$sql = "SELECT password FROM ".$tableName." WHERE email=:email";
		// $sql = "SELECT * FROM ".$tableName." WHERE email=".$email;
		$result = $conn->prepare($sql);
		
		$result->execute(['email' => $email]);

		// $result = $conn->query($sql);

		// $result = mysqli_query($this->conn, $sql);

		if ($result->rowCount() > 0) {

			// $row = $result->fetch();

			$row = $result->fetch(\PDO::FETCH_OBJ);

			// return $row;

			// return $row->password;

			// return $this->verifyHash($password,$row->password);

			// return self::verifyHash($password,$row->password);

			if (self::verifyHash($password,$row->password)) {


				$userData = self::userSession($email);

				// return $userData;				



				$data=array(
					'id' => $userData->id,		
					'email' => $userData->email,		
					'role_id' => $userData->role_id										
				);

				return $data;

				
				// $this->session->set_userdata('user',$data);

				
				// $userInfo = $this->session->userdata('user');

				// $this->nivUsers($userInfo);

				
				// $this->lastAccess($email);




			}

		} else {

			// echo "0 results";
			
		}



	}

	public static function verifyHash($password,$hash)
	{
		return password_verify($password,$hash);

	}

	public static function getUserTokenLogin($tableName,$email, $access_token,$dbNumber = null)
	{ 

		// print_r($email);

		// exit;

		

		// $conn = IpModel::getConnection();

		$conn = self::getConnection($dbNumber);

		// $sql = "SELECT * FROM users";
		// $sql = "SELECT password FROM USERS"." WHERE email=".$email;
		$sql = "SELECT token_hash FROM ".$tableName." WHERE email=:email";
		// $sql = "SELECT * FROM ".$tableName." WHERE email=".$email;
		$result = $conn->prepare($sql);
		
		$result->execute(['email' => $email]);

		// $result = $conn->query($sql);

		// $result = mysqli_query($this->conn, $sql);

		if ($result->rowCount() > 0) {

			// $row = $result->fetch();

			$row = $result->fetch(\PDO::FETCH_OBJ);

			// return $row;

			// return $row->token_hash;

			// return $access_token;

			// return $row->password;

			// return $this->verifyHash($password,$row->password);

			// return self::verifyHash($password,$row->password);

			// return hash_equals($access_token,$access_token);

			return self::verifyHashToken($access_token,$row->token_hash);

			// if (self::verifyHashToken($access_token,$row->token_hash)) {



			// 	return $access_token;				





			// }

		} else {

			// echo "0 results";
			
		}



	}

	public static function verifyHashToken($accesstoken,$tokenhash)
	{
		return password_verify($accesstoken,$tokenhash);

		// return hash_equals($accesstoken, $tokenhash);

	}

	public static function validUserToken($tableName,$token_hash,$dbNumber = null)
	{ 

		// print_r($token_hash);

		// exit;

		

		// $conn = IpModel::getConnection();

		$conn = self::getConnection($dbNumber);

		// $sql = "SELECT * FROM users";
		// $sql = "SELECT password FROM USERS"." WHERE email=".$email;
		$sql = "SELECT token_hash FROM ".$tableName." WHERE token_hash=:token_hash  LIMIT 1";
		// $sql = "SELECT * FROM ".$tableName." WHERE email=".$email;
		$result = $conn->prepare($sql);
		
		$result->execute(['token_hash' => $token_hash]);

		// $result = $conn->query($sql);

		// $result = mysqli_query($this->conn, $sql);

		if ($result->rowCount() > 0) {

			// $row = $result->fetch();

			$row = $result->fetch(\PDO::FETCH_OBJ);

			// return $row;

			return $row->token_hash;

			// return $access_token;

			// return $row->password;

			// return $this->verifyHash($password,$row->password);

			// return self::verifyHash($password,$row->password);

			return hash_equals($token_hash,$row->token_hash);

			// return self::verifyHashToken($access_token,$row->token_hash);

			// if (self::verifyHashToken($access_token,$row->token_hash)) {



			// 	return $access_token;				





			// }

		} else {

			// echo "0 results";
			
		}



	}




	public static function userSession($email,$dbNumber = null)
	{
		

		$conn = self::getConnection($dbNumber);

		// $sql = "SELECT * FROM users";
		// $sql = "SELECT password FROM USERS"." WHERE email=".$email;
		$sql = "SELECT id,email,role_id FROM users"." WHERE email=:email";
		// $sql = "SELECT * FROM ".$tableName." WHERE email=".$email;
		$result = $conn->prepare($sql);
		
		$result->execute(['email' => $email]);

		// $result = $conn->query($sql);

		// $result = mysqli_query($this->conn, $sql);

		if ($result->rowCount() > 0) {

			// $row = $result->fetch();

			$row = $result->fetch(\PDO::FETCH_OBJ);

			// return $row;

			// return $row->password;

			// return $this->verifyHash($password,$row->password);

			// return self::verifyHash($password,$row->password);

			return $row;	

		} else {

			// echo "0 results";
			
		}	
		
	}

	public static function createAuthTable($tableName,$dbNumber = null)
	{ 

		

		$conn = self::getConnection($dbNumber);

		$sql = "CREATE TABLE if not exists ".$tableName."(
			id integer AUTO_INCREMENT PRIMARY KEY,
			email varchar(255),
			username varchar(255),
			password varchar(255),
			role_id integer,
			token_hash varchar(255),
			expire_in date 
		)";

		// $sql = "CREATE TABLE if not exists ".$tableName."(
		// 	id integer AUTO_INCREMENT PRIMARY KEY,
		// 	email varchar(255),
		// 	username varchar(255),
		// 	password varchar(255),
		// 	role_id integer
		// )";

		// $sql = "ers"." WHERE email=:email";
		// $sql = "SELECT * FROM ".$tableName." WHERE email=".$email;
		// $result = $conn->prepare($sql);
		
		// $result->execute([
		// 	'email' => $email
		// ]);		


		$result = $conn->query($sql);


		// Process the result set
		if ($result->rowCount() > 0) {

			// $row = $result->fetch();

			// $row = $result->setFetchMode(PDO::FETCH_NUM);

			// $row = $result->fetchAll();

			// return $result->setFetchMode(PDO::FETCH_NUM);

			// return $row;

		} else {

			// echo "0 results";

		}	



	}

	

	public static function getConnection($dbNumber = null)
	// public function getConnection5()
	{ 


		switch (DATABASE::DB_DRIVER) {
			case "mysql":

			switch ($dbNumber) {
				case 1:

				// $conn = self::getPdo(DB_HOST, DB_DATABASE, DB_USERNAME, DB_PASSWORD);
				$conn = self::getPdo(DATABASE::DB_HOST, DATABASE::DB_DATABASE, DATABASE::DB_USERNAME, DATABASE::DB_PASSWORD);


				return $conn;
				
				break;		
				case 2:	

				// $conn = self::getPdo(DB_SECOND_HOST, DB_SECOND_DATABASE, DB_SECOND_USERNAME, DB_SECOND_PASSWORD);

				$conn = self::getPdo(DATABASE::DB_SECOND_HOST, DATABASE::DB_SECOND_DATABASE, DATABASE::DB_SECOND_USERNAME, DATABASE::DB_SECOND_PASSWORD);

				return $conn;	

				break;

				default:

				// echo "Limit Connection";

				// $conn = self::getPdo(DB_HOST, DB_DATABASE, DB_USERNAME, DB_PASSWORD);
				$conn = self::getPdo(DATABASE::DB_HOST, DATABASE::DB_DATABASE, DATABASE::DB_USERNAME, DATABASE::DB_PASSWORD);

				return $conn;							
			}

			
			// $conn = self::getPdo(DB_HOST, DB_DATABASE, DB_USERNAME, DB_PASSWORD);

			// return $conn;			


			break;		
			case "mysqli":	

			echo "mysqli";

			// $connec = mysqli_connect(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_DATABASE);

			// if (!$connec) {
			// 	die("Connection failed: " . mysqli_connect_error());
			// }


			// return $connec;

			break;

			case "pgsql":	

			echo "pgsql";	

			break;

			case "sqlite":	

			echo "sqlite";	

			break;
			default:

			echo "No driver Found";							
		}



		

	}

	public static function getpdo($servername, $dbname, $username, $password) 
	{

		// echo "test";

		try {
			$connec = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);

			$connec->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
				// echo "Connected successfully";

			return $connec;	

		} catch(PDOException $e) {
			echo "Connection failed: " . $e->getMessage();
		}	


	}

	public function getDebug($appState) 
	{

		// echo "test";

		if ($appState = 'development') {

			ini_set('display_errors', 1);
			ini_set('display_startup_errors', 1);

			error_reporting(E_ALL);	

		} else {
			
			ini_set('display_errors', 0);
			ini_set('display_startup_errors', 0);

		}		


	}    							
}
