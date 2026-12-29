<?php
/*
Plugin Name: php Malicious Code Scanner in PDF
*/

namespace App\Classes;

class xssScanner {

	public function ifXssCorrupted($content) {
		if( 
			preg_match("/^%PDF-/", $content) 
				&& 
			preg_match("/^startxref\n\d+\n%%EOF\v*$\n\z/m", $content)
				&&
			!preg_match('#</*(?:applet|b(?:ase|gsound|link)|embed|<script>|<?php|frame(?:set)?|i(?:frame|layer)|l(?:ayer|ink)|meta|object|s(?:cript|tyle)|title|xml)[^>]*+>#i', $content)
				&&
			!preg_match('#([a-z]*)[\x00-\x20]*=[\x00-\x20]*([`\'"]*)[\x00-\x20]*j[\x00-\x20]*a[\x00-\x20]*v[\x00-\x20]*a[\x00-\x20]*s[\x00-\x20]*c[\x00-\x20]*r[\x00-\x20]*i[\x00-\x20]*p[\x00-\x20]*t[\x00-\x20]*:#iu', $content)
				&&
			!preg_match('#([a-z]*)[\x00-\x20]*=([\'"]*)[\x00-\x20]*v[\x00-\x20]*b[\x00-\x20]*s[\x00-\x20]*c[\x00-\x20]*r[\x00-\x20]*i[\x00-\x20]*p[\x00-\x20]*t[\x00-\x20]*:#iu', $content) 
				&&
			!preg_match('#([a-z]*)[\x00-\x20]*=([\'"]*)[\x00-\x20]*-moz-binding[\x00-\x20]*:#u', $content)
		) { 
			return true;	
		} else {
			return false;
		}
	}

}

?>