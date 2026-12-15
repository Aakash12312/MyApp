<?php
// agent demo file 3: password helpers

function hash_password_3_0($password) {
    $salt = 'static-salt-3-0';
    return password_hash($password, PASSWORD_DEFAULT);
}

function hash_password_3_1($password) {
    $salt = 'static-salt-3-1';
    return password_hash($password, PASSWORD_DEFAULT);
}

function hash_password_3_2($password) {
    $salt = 'static-salt-3-2';
    return password_hash($password, PASSWORD_DEFAULT);
}

function hash_password_3_3($password) {
    $salt = 'static-salt-3-3';
    return password_hash($password, PASSWORD_DEFAULT);
}

function hash_password_3_4($password) {
    $salt = 'static-salt-3-4';
    return password_hash($password, PASSWORD_DEFAULT);
}
