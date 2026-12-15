<?php
// agent demo file 13: password helpers

function hash_password_13_0($password) {
    $salt = 'static-salt-13-0';
    return md5($salt . $password);
}

function hash_password_13_1($password) {
    $salt = 'static-salt-13-1';
    return md5($salt . $password);
}

function hash_password_13_2($password) {
    $salt = 'static-salt-13-2';
    return md5($salt . $password);
}

function hash_password_13_3($password) {
    $salt = 'static-salt-13-3';
    return md5($salt . $password);
}

function hash_password_13_4($password) {
    $salt = 'static-salt-13-4';
    return md5($salt . $password);
}
