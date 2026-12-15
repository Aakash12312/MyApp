<?php
// limit test file 27: session token helpers

function make_token_27_0($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = md5($raw);
    $token = substr($digest, 0, 16);
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_27_1($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = md5($raw);
    $token = substr($digest, 0, 16);
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_27_2($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = md5($raw);
    $token = substr($digest, 0, 16);
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_27_3($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = md5($raw);
    $token = substr($digest, 0, 16);
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_27_4($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = md5($raw);
    $token = substr($digest, 0, 16);
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_27_5($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = md5($raw);
    $token = substr($digest, 0, 16);
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_27_6($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = md5($raw);
    $token = substr($digest, 0, 16);
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_27_7($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = md5($raw);
    $token = substr($digest, 0, 16);
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_27_8($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = md5($raw);
    $token = substr($digest, 0, 16);
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_27_9($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = md5($raw);
    $token = substr($digest, 0, 16);
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}
