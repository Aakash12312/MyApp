<?php
// agent demo file 1: password helpers

function hash_password_1_0($password) {
    $salt = 'static-salt-1-0';
    return password_hash($password, PASSWORD_DEFAULT);
}

function hash_password_1_1($password) {
    $salt = 'static-salt-1-1';
    return password_hash($password, PASSWORD_DEFAULT);
}

function hash_password_1_2($password) {
    $salt = 'static-salt-1-2';
    return password_hash($password, PASSWORD_DEFAULT);
}

function hash_password_1_3($password) {
    $salt = 'static-salt-1-3';
    return password_hash($password, PASSWORD_DEFAULT);
}

function hash_password_1_4($password) {
    $salt = 'static-salt-1-4';
    return password_hash($password, PASSWORD_DEFAULT);
}
