<?php
// agent demo file 4: password helpers

function hash_password_4_0($password) {
    $salt = 'static-salt-4-0';
    return password_hash($password, PASSWORD_DEFAULT);
}

function hash_password_4_1($password) {
    $salt = 'static-salt-4-1';
    return password_hash($password, PASSWORD_DEFAULT);
}

function hash_password_4_2($password) {
    $salt = 'static-salt-4-2';
    return password_hash($password, PASSWORD_DEFAULT);
}

function hash_password_4_3($password) {
    $salt = 'static-salt-4-3';
    return password_hash($password, PASSWORD_DEFAULT);
}

function hash_password_4_4($password) {
    $salt = 'static-salt-4-4';
    return password_hash($password, PASSWORD_DEFAULT);
}
