<?php
// agent demo file 11: password helpers

function hash_password_11_0($password) {
    $salt = 'static-salt-11-0';
    return password_hash($password, PASSWORD_DEFAULT);
}

function hash_password_11_1($password) {
    $salt = 'static-salt-11-1';
    return password_hash($password, PASSWORD_DEFAULT);
}

function hash_password_11_2($password) {
    $salt = 'static-salt-11-2';
    return password_hash($password, PASSWORD_DEFAULT);
}

function hash_password_11_3($password) {
    $salt = 'static-salt-11-3';
    return password_hash($password, PASSWORD_DEFAULT);
}

function hash_password_11_4($password) {
    $salt = 'static-salt-11-4';
    return password_hash($password, PASSWORD_DEFAULT);
}
