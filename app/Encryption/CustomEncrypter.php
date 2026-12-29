<?php

namespace App\Encryption;

use Illuminate\Contracts\Encryption\Encrypter as EncrypterContract;
use RuntimeException;

class CustomEncrypter implements EncrypterContract {
    
    protected $key;
    protected $cipher = 'AES-256-CBC';

    public function __construct($key) {
        $this->key = $key;
    }

    public function encrypt($value, $serialize = true) {
        $ivLength = openssl_cipher_iv_length($this->cipher);
        $iv = random_bytes($ivLength);

        $value = $serialize ? serialize($value) : $value;

        $encrypted = openssl_encrypt($value, $this->cipher, $this->key, OPENSSL_RAW_DATA, $iv);

        if ($encrypted === false) {
            return false; //redirect('/login');
            //throw new RuntimeException('Encryption failed.'); 
        }

        return base64_encode($iv . $encrypted);
    }

    public function decrypt($payload, $unserialize = true) {
        $decoded = base64_decode($payload, true);

        if ($decoded === false) {
            return false; //redirect('/login');
            //throw new RuntimeException('Invalid base64.');
        }

        $ivLength = openssl_cipher_iv_length($this->cipher);
        $iv = substr($decoded, 0, $ivLength);
        $encrypted = substr($decoded, $ivLength);

        $decrypted = openssl_decrypt($encrypted, $this->cipher, $this->key, OPENSSL_RAW_DATA, $iv);

        if ($decrypted === false) {
            return false; //redirect('/login');
            //throw new RuntimeException('Decryption failed.');
        }

        return $unserialize ? unserialize($decrypted) : $decrypted;
    }

    public function getKey() {
        return $this->key;
    }

    public function getAllKeys(): array {
        return [$this->key];
    }

    public function getPreviousKeys(): array {
        return []; // No previous keys in this custom encrypter
    }
    
}