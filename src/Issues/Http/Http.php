<?php

namespace Issues\Http;

use DateTimeImmutable;


class Http  
{

	// public static function conflict($msg) {

	// 	header("HTTP/1.1 409 Conflict");

	// 	echo $msg;

	// }	 

	
	public static function conflict($msg) {

		header("HTTP/1.1 409 Conflict");

		echo $msg;

	}

	public static function unauthorized($msg) {

		header("HTTP/1.1 401 Unauthorized");

		echo $msg;

	}

	public static function setBearerToken() {


// Genera 32 bytes aleatorios (64 caracteres hexadecimales)
		$token = bin2hex(random_bytes(32));

// Guarda solo el hash en BD (nunca el token en texto plano)
		// $tokenHash = hash('sha256', $token);

		$tokenHash = password_hash($token,PASSWORD_BCRYPT);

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
