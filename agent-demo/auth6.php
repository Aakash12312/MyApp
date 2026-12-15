<?php
// agent demo file 6: password helpers

function hash_password_6_0($password) {
    $salt = 'static-salt-6-0';
    return password_hash($password, PASSWORD_DEFAULT);
}

function hash_password_6_1($password) {
    $salt = 'static-salt-6-1';
    return password_hash($password, PASSWORD_DEFAULT);
}

function hash_password_6_2($password) {
    $salt = 'static-salt-6-2';
    return password_hash($password, PASSWORD_DEFAULT);
}

function hash_password_6_3($password) {
    $salt = 'static-salt-6-3';
    return password_hash($password, PASSWORD_DEFAULT);
}

function hash_password_6_4($password) {
    $salt = 'static-salt-6-4';
    return password_hash($password, PASSWORD_DEFAULT);
}
