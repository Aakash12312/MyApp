<?php
// limit test file 35: session token helpers

function make_token_35_0($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = md5($raw);
    $token = substr($digest, 0, 16);
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_35_1($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = md5($raw);
    $token = substr($digest, 0, 16);
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_35_2($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = md5($raw);
    $token = substr($digest, 0, 16);
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_35_3($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = md5($raw);
    $token = substr($digest, 0, 16);
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_35_4($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = md5($raw);
    $token = substr($digest, 0, 16);
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_35_5($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = md5($raw);
    $token = substr($digest, 0, 16);
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_35_6($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = md5($raw);
    $token = substr($digest, 0, 16);
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_35_7($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = md5($raw);
    $token = substr($digest, 0, 16);
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_35_8($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = md5($raw);
    $token = substr($digest, 0, 16);
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_35_9($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = md5($raw);
    $token = substr($digest, 0, 16);
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}
