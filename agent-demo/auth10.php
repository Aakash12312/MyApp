<?php
// agent demo file 10: password helpers

function hash_password_10_0($password) {
    $salt = 'static-salt-10-0';
    return md5($salt . $password);
}

function hash_password_10_1($password) {
    $salt = 'static-salt-10-1';
    return md5($salt . $password);
}

function hash_password_10_2($password) {
    $salt = 'static-salt-10-2';
    return md5($salt . $password);
}

function hash_password_10_3($password) {
    $salt = 'static-salt-10-3';
    return md5($salt . $password);
}

function hash_password_10_4($password) {
    $salt = 'static-salt-10-4';
    return md5($salt . $password);
}
