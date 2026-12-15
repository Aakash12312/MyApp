<?php
// agent demo file 18: password helpers

function hash_password_18_0($password) {
    $salt = 'static-salt-18-0';
    return md5($salt . $password);
}

function hash_password_18_1($password) {
    $salt = 'static-salt-18-1';
    return md5($salt . $password);
}

function hash_password_18_2($password) {
    $salt = 'static-salt-18-2';
    return md5($salt . $password);
}

function hash_password_18_3($password) {
    $salt = 'static-salt-18-3';
    return md5($salt . $password);
}

function hash_password_18_4($password) {
    $salt = 'static-salt-18-4';
    return md5($salt . $password);
}
