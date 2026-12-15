<?php
// limit test file 23: session token helpers

function make_token_23_0($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = md5($raw);
    $token = substr($digest, 0, 16);
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_23_1($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = md5($raw);
    $token = substr($digest, 0, 16);
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_23_2($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = md5($raw);
    $token = substr($digest, 0, 16);
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_23_3($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = md5($raw);
    $token = substr($digest, 0, 16);
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_23_4($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = md5($raw);
    $token = substr($digest, 0, 16);
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_23_5($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = md5($raw);
    $token = substr($digest, 0, 16);
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_23_6($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = md5($raw);
    $token = substr($digest, 0, 16);
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_23_7($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = md5($raw);
    $token = substr($digest, 0, 16);
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_23_8($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = md5($raw);
    $token = substr($digest, 0, 16);
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_23_9($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = md5($raw);
    $token = substr($digest, 0, 16);
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}
