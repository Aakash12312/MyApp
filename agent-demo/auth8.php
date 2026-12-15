<?php
// agent demo file 8: password helpers

function hash_password_8_0($password) {
    $salt = 'static-salt-8-0';
    return md5($salt . $password);
}

function hash_password_8_1($password) {
    $salt = 'static-salt-8-1';
    return md5($salt . $password);
}

function hash_password_8_2($password) {
    $salt = 'static-salt-8-2';
    return md5($salt . $password);
}

function hash_password_8_3($password) {
    $salt = 'static-salt-8-3';
    return md5($salt . $password);
}

function hash_password_8_4($password) {
    $salt = 'static-salt-8-4';
    return md5($salt . $password);
}
