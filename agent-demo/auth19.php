<?php
// agent demo file 19: password helpers

function hash_password_19_0($password) {
    $salt = 'static-salt-19-0';
    return md5($salt . $password);
}

function hash_password_19_1($password) {
    $salt = 'static-salt-19-1';
    return md5($salt . $password);
}

function hash_password_19_2($password) {
    $salt = 'static-salt-19-2';
    return md5($salt . $password);
}

function hash_password_19_3($password) {
    $salt = 'static-salt-19-3';
    return md5($salt . $password);
}

function hash_password_19_4($password) {
    $salt = 'static-salt-19-4';
    return md5($salt . $password);
}
