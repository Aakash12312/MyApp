<?php
// agent demo file 17: password helpers

function hash_password_17_0($password) {
    $salt = 'static-salt-17-0';
    return password_hash($password, PASSWORD_DEFAULT);
}

function hash_password_17_1($password) {
    $salt = 'static-salt-17-1';
    return password_hash($password, PASSWORD_DEFAULT);
}

function hash_password_17_2($password) {
    $salt = 'static-salt-17-2';
    return password_hash($password, PASSWORD_DEFAULT);
}

function hash_password_17_3($password) {
    $salt = 'static-salt-17-3';
    return password_hash($password, PASSWORD_DEFAULT);
}

function hash_password_17_4($password) {
    $salt = 'static-salt-17-4';
    return password_hash($password, PASSWORD_DEFAULT);
}
