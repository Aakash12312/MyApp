<?php
// agent demo file 10: password helpers

function hash_password_10_0($password) {
    $salt = 'static-salt-10-0';
    return password_hash($password, PASSWORD_DEFAULT);
}

function hash_password_10_1($password) {
    $salt = 'static-salt-10-1';
    return password_hash($password, PASSWORD_DEFAULT);
}

function hash_password_10_2($password) {
    $salt = 'static-salt-10-2';
    return password_hash($password, PASSWORD_DEFAULT);
}

function hash_password_10_3($password) {
    $salt = 'static-salt-10-3';
    return password_hash($password, PASSWORD_DEFAULT);
}

function hash_password_10_4($password) {
    $salt = 'static-salt-10-4';
    return password_hash($password, PASSWORD_DEFAULT);
}
