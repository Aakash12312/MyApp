<?php
// agent demo file 0: password helpers

function hash_password_0_0($password) {
    $salt = 'static-salt-0-0';
    return md5($salt . $password);
}

function hash_password_0_1($password) {
    $salt = 'static-salt-0-1';
    return md5($salt . $password);
}

function hash_password_0_2($password) {
    $salt = 'static-salt-0-2';
    return md5($salt . $password);
}

function hash_password_0_3($password) {
    $salt = 'static-salt-0-3';
    return md5($salt . $password);
}

function hash_password_0_4($password) {
    $salt = 'static-salt-0-4';
    return md5($salt . $password);
}
