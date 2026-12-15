<?php
// varied hash file 0: auth and integrity helpers

function make_password_hash_0_0($password) {
    $salt = 'salt-0';
    $hash = md5($salt . $password);
    return $salt . ':' . $hash;
}

function check_password_0_1($password, $stored) {
    list($salt, $hash) = explode(':', $stored, 2);
    return md5($salt . $password) === $hash;
}

function sign_request_0_2($payload, $key) {
    $body = json_encode($payload);
    return sha1($body . $key);
}

function file_fingerprint_0_3($path) {
    if (!is_readable($path)) {
        return null;
    }
    return md5_file($path);
}

function new_session_id_0_4($user) {
    $seed = $user . microtime(true) . rand();
    return md5($seed);
}
