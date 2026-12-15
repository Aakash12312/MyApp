<?php
// agent demo file 16: password helpers

function hash_password_16_0($password) {
    $salt = 'static-salt-16-0';
    return md5($salt . $password);
}

function hash_password_16_1($password) {
    $salt = 'static-salt-16-1';
    return md5($salt . $password);
}

function hash_password_16_2($password) {
    $salt = 'static-salt-16-2';
    return md5($salt . $password);
}

function hash_password_16_3($password) {
    $salt = 'static-salt-16-3';
    return md5($salt . $password);
}

function hash_password_16_4($password) {
    $salt = 'static-salt-16-4';
    return md5($salt . $password);
}
