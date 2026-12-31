<?php

namespace Issues\Http;

use App\Models\Security;

use DateTimeImmutable;


class Http  
{

	public static function ok($msg = null) {

		header("HTTP/1.1 200 OK");

		if ($msg) {

			echo $msg;
		}

		

	}	 

	
	public static function conflict($msg = null) {

		header("HTTP/1.1 409 Conflict");

		if ($msg) {

			echo $msg;
		}

	}

	public static function unauthorized($msg = null) {

		header("HTTP/1.1 401 Unauthorized");

		if ($msg) {

			echo $msg;
		}

	}

	public static function setBearerToken() {


// Genera 32 bytes aleatorios (64 caracteres hexadecimales)
		$token = bin2hex(random_bytes(32));

// Guarda solo el hash en BD (nunca el token en texto plano)
		$tokenHash = hash('sha256', $token);

		// $tokenHash = password_hash($token,PASSWORD_BCRYPT);

		// $tokenHash = hash_hmac('sha256', $token, $secret);

		$expiresAt = (new DateTimeImmutable('+1 hour'))->format('Y-m-d H:i:s');

// Ejemplo de respuesta al login
		// echo json_encode([
		// 	'token_type' => 'Bearer',
		// 	'access_token' => $token,
		// 	'expires_in' => 3600,
		// ]);

		$data = array(
			'token_type' => 'Bearer',
			'access_token' => $token,
			'token_hash' => $tokenHash,
			// 'expires_in' => 3600,
			'expires_in' => $expiresAt,
		);

		// $resp = json_decode($data);

		return $data;

	}

	public static function validBearerToken() {

		$headers = function_exists('getallheaders') ? getallheaders() : [];
		$authHeader = $headers['Authorization']
		?? $headers['authorization']
		?? $_SERVER['HTTP_AUTHORIZATION']
		?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION']
		?? '';

		// print_r($headers);

		// print_r($headers['Authorization']);

		// print_r($_SERVER['HTTP_AUTHORIZATION']);

		if (preg_match('/^Bearer\s+(\S+)$/i', $authHeader, $matches)) {
			// return $matches[1];

			// print_r($matches[1]);

			// exit;

			// $token = bin2hex(random_bytes(32));

			// $hashtoken = password_hash($matches[1],PASSWORD_BCRYPT);

			$security = new Security();

			$tokenHash = hash('sha256', $matches[1]);

			// $usertoken = $security->checkBearerToken('users',$matches[1]);

			$usertoken = $security->checkBearerToken('users',$tokenHash);

			// $usertoken = $security->checkBearerToken('users',$hashtoken);

			// $usertoken = $security->validUserToken('users',$hashtoken);

			// print_r($usertoken);

			// exit;

			if ($usertoken) {

				// return $usertoken; 

				// echo "ok";

				http_response_code(200);

				return true;
				
			}
		}

		http_response_code(401);
		echo json_encode(['error' => 'Token not Found']);
		exit;

	}	

	public static function getBearerToken1(): ?string
	{

		$headers = function_exists('getallheaders') ? getallheaders() : [];
		$authHeader = $headers['Authorization']
		?? $headers['authorization']
		?? $_SERVER['HTTP_AUTHORIZATION']
		?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION']
		?? '';

		if (preg_match('/^Bearer\s+(\S+)$/i', $authHeader, $matches)) {
			return $matches[1];
		}

		return null;

		$token = getBearerToken();
		if (!$token) {
			http_response_code(401);
			echo json_encode(['error' => 'Token no proporcionado']);
			exit;
		}

		$incomingHash = hash('sha256', $token);

// Compara el hash contra tu BD y verifica que no haya expirado ni sido revocado
// Usa hash_equals($storedHash, $incomingHash) si comparas cadenas en memoria.
	}

	








}
