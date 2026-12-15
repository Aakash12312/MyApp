<?php
// agent demo file 14: password helpers

function hash_password_14_0($password) {
    $salt = 'static-salt-14-0';
    return md5($salt . $password);
}

function hash_password_14_1($password) {
    $salt = 'static-salt-14-1';
    return md5($salt . $password);
}

function hash_password_14_2($password) {
    $salt = 'static-salt-14-2';
    return md5($salt . $password);
}

function hash_password_14_3($password) {
    $salt = 'static-salt-14-3';
    return md5($salt . $password);
}

function hash_password_14_4($password) {
    $salt = 'static-salt-14-4';
    return md5($salt . $password);
}
