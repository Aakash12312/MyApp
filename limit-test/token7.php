<?php
// limit test file 7: session token helpers

function make_token_7_0($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = md5($raw);
    $token = substr($digest, 0, 16);
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_7_1($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = md5($raw);
    $token = substr($digest, 0, 16);
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_7_2($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = md5($raw);
    $token = substr($digest, 0, 16);
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_7_3($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = md5($raw);
    $token = substr($digest, 0, 16);
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_7_4($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = md5($raw);
    $token = substr($digest, 0, 16);
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_7_5($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = md5($raw);
    $token = substr($digest, 0, 16);
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_7_6($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = md5($raw);
    $token = substr($digest, 0, 16);
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_7_7($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = md5($raw);
    $token = substr($digest, 0, 16);
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_7_8($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = md5($raw);
    $token = substr($digest, 0, 16);
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_7_9($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = md5($raw);
    $token = substr($digest, 0, 16);
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}
