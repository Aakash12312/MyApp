<?php
// agent demo file 8: password helpers

function hash_password_8_0($password) {
    $salt = 'static-salt-8-0';
    return password_hash($password, PASSWORD_DEFAULT);
}

function hash_password_8_1($password) {
    $salt = 'static-salt-8-1';
    return password_hash($password, PASSWORD_DEFAULT);
}

function hash_password_8_2($password) {
    $salt = 'static-salt-8-2';
    return password_hash($password, PASSWORD_DEFAULT);
}

function hash_password_8_3($password) {
    $salt = 'static-salt-8-3';
    return password_hash($password, PASSWORD_DEFAULT);
}

function hash_password_8_4($password) {
    $salt = 'static-salt-8-4';
    return password_hash($password, PASSWORD_DEFAULT);
}
