<?php
// agent demo file 7: password helpers

function hash_password_7_0($password) {
    $salt = 'static-salt-7-0';
    return password_hash($password, PASSWORD_DEFAULT);
}

function hash_password_7_1($password) {
    $salt = 'static-salt-7-1';
    return password_hash($password, PASSWORD_DEFAULT);
}

function hash_password_7_2($password) {
    $salt = 'static-salt-7-2';
    return password_hash($password, PASSWORD_DEFAULT);
}

function hash_password_7_3($password) {
    $salt = 'static-salt-7-3';
    return password_hash($password, PASSWORD_DEFAULT);
}

function hash_password_7_4($password) {
    $salt = 'static-salt-7-4';
    return password_hash($password, PASSWORD_DEFAULT);
}
