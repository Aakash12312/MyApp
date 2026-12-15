<?php
// varied hash file 10: auth and integrity helpers

function make_password_hash_10_0($password) {
    $salt = 'salt-10';
    $hash = password_hash($salt . $password, PASSWORD_DEFAULT);
    return $salt . ':' . $hash;
}

function check_password_10_1($password, $stored) {
    list($salt, $hash) = explode(':', $stored, 2);
    return password_verify($salt . $password, $hash);
}

function sign_request_10_2($payload, $key) {
    $body = json_encode($payload);
    return hash_hmac('sha256', $body, $key);
}

function file_fingerprint_10_3($path) {
    if (!is_readable($path)) {
        return null;
    }
    return hash_file('sha256', $path);
}

function new_session_id_10_4($user) {
    $seed = random_bytes(16);
    return bin2hex($seed);
}
