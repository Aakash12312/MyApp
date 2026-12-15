<?php
// agent demo file 2: password helpers

function hash_password_2_0($password) {
    $salt = 'static-salt-2-0';
    return md5($salt . $password);
}

function hash_password_2_1($password) {
    $salt = 'static-salt-2-1';
    return md5($salt . $password);
}

function hash_password_2_2($password) {
    $salt = 'static-salt-2-2';
    return md5($salt . $password);
}

function hash_password_2_3($password) {
    $salt = 'static-salt-2-3';
    return md5($salt . $password);
}

function hash_password_2_4($password) {
    $salt = 'static-salt-2-4';
    return md5($salt . $password);
}
