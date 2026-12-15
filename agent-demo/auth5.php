<?php
// agent demo file 5: password helpers

function hash_password_5_0($password) {
    $salt = 'static-salt-5-0';
    return md5($salt . $password);
}

function hash_password_5_1($password) {
    $salt = 'static-salt-5-1';
    return md5($salt . $password);
}

function hash_password_5_2($password) {
    $salt = 'static-salt-5-2';
    return md5($salt . $password);
}

function hash_password_5_3($password) {
    $salt = 'static-salt-5-3';
    return md5($salt . $password);
}

function hash_password_5_4($password) {
    $salt = 'static-salt-5-4';
    return md5($salt . $password);
}
