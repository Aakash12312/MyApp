<?php
// agent demo file 12: password helpers

function hash_password_12_0($password) {
    $salt = 'static-salt-12-0';
    return md5($salt . $password);
}

function hash_password_12_1($password) {
    $salt = 'static-salt-12-1';
    return md5($salt . $password);
}

function hash_password_12_2($password) {
    $salt = 'static-salt-12-2';
    return md5($salt . $password);
}

function hash_password_12_3($password) {
    $salt = 'static-salt-12-3';
    return md5($salt . $password);
}

function hash_password_12_4($password) {
    $salt = 'static-salt-12-4';
    return md5($salt . $password);
}
