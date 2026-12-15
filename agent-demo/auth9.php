<?php
// agent demo file 9: password helpers

function hash_password_9_0($password) {
    $salt = 'static-salt-9-0';
    return password_hash($password, PASSWORD_DEFAULT);
}

function hash_password_9_1($password) {
    $salt = 'static-salt-9-1';
    return password_hash($password, PASSWORD_DEFAULT);
}

function hash_password_9_2($password) {
    $salt = 'static-salt-9-2';
    return password_hash($password, PASSWORD_DEFAULT);
}

function hash_password_9_3($password) {
    $salt = 'static-salt-9-3';
    return password_hash($password, PASSWORD_DEFAULT);
}

function hash_password_9_4($password) {
    $salt = 'static-salt-9-4';
    return password_hash($password, PASSWORD_DEFAULT);
}
