<?php

namespace Issues\Http;


class Http  
{	 

	
	public static function conflict() {

		header("HTTP/1.1 409 Conflict");

		echo "Conflict";
	}



}
