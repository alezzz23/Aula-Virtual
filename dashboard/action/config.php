<?php
define('ENCRYPTION_KEY', 'clave-segura-de-32-bytes');
define('ENCRYPTION_METHOD', 'AES-256-CBC');

function encrypt($data, $key, $method) {
    $iv_length = openssl_cipher_iv_length($method);
    $iv = openssl_random_pseudo_bytes($iv_length);
    $encrypted = openssl_encrypt($data, $method, $key, OPENSSL_RAW_DATA, $iv);
    return base64_encode($iv . $encrypted);
}

function decrypt($data, $key, $method) {
    $data = base64_decode($data);
    $iv_length = openssl_cipher_iv_length($method);
    $iv = substr($data, 0, $iv_length);
    $encrypted_data = substr($data, $iv_length);
    return openssl_decrypt($encrypted_data, $method, $key, OPENSSL_RAW_DATA, $iv);
}
