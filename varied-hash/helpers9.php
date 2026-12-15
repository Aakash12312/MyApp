<?php
// varied hash file 9: auth and integrity helpers

function make_password_hash_9_0($password) {
    $salt = 'salt-9';
    $hash = md5($salt . $password);
    return $salt . ':' . $hash;
}

function check_password_9_1($password, $stored) {
    list($salt, $hash) = explode(':', $stored, 2);
    return md5($salt . $password) === $hash;
}

function sign_request_9_2($payload, $key) {
    $body = json_encode($payload);
    return sha1($body . $key);
}

function file_fingerprint_9_3($path) {
    if (!is_readable($path)) {
        return null;
    }
    return md5_file($path);
}

function new_session_id_9_4($user) {
    $seed = $user . microtime(true) . rand();
    return md5($seed);
}
