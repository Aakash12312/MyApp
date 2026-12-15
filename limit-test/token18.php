<?php
// limit test file 18: session token helpers

function make_token_18_0($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = md5($raw);
    $token = substr($digest, 0, 16);
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_18_1($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = md5($raw);
    $token = substr($digest, 0, 16);
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_18_2($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = md5($raw);
    $token = substr($digest, 0, 16);
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_18_3($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = md5($raw);
    $token = substr($digest, 0, 16);
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_18_4($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = md5($raw);
    $token = substr($digest, 0, 16);
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_18_5($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = md5($raw);
    $token = substr($digest, 0, 16);
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_18_6($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = md5($raw);
    $token = substr($digest, 0, 16);
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_18_7($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = md5($raw);
    $token = substr($digest, 0, 16);
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_18_8($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = md5($raw);
    $token = substr($digest, 0, 16);
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_18_9($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = md5($raw);
    $token = substr($digest, 0, 16);
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}
