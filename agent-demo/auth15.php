<?php
// agent demo file 15: password helpers

function hash_password_15_0($password) {
    $salt = 'static-salt-15-0';
    return md5($salt . $password);
}

function hash_password_15_1($password) {
    $salt = 'static-salt-15-1';
    return md5($salt . $password);
}

function hash_password_15_2($password) {
    $salt = 'static-salt-15-2';
    return md5($salt . $password);
}

function hash_password_15_3($password) {
    $salt = 'static-salt-15-3';
    return md5($salt . $password);
}

function hash_password_15_4($password) {
    $salt = 'static-salt-15-4';
    return md5($salt . $password);
}
