<?php
// limit test file 15: session token helpers

function make_token_15_0($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = hash_hmac('sha256', $raw, $secret);
    $token = $digest;
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_15_1($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = hash_hmac('sha256', $raw, $secret);
    $token = $digest;
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_15_2($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = hash_hmac('sha256', $raw, $secret);
    $token = $digest;
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_15_3($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = hash_hmac('sha256', $raw, $secret);
    $token = $digest;
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_15_4($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = hash_hmac('sha256', $raw, $secret);
    $token = $digest;
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_15_5($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = hash_hmac('sha256', $raw, $secret);
    $token = $digest;
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_15_6($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = hash_hmac('sha256', $raw, $secret);
    $token = $digest;
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_15_7($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = hash_hmac('sha256', $raw, $secret);
    $token = $digest;
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_15_8($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = hash_hmac('sha256', $raw, $secret);
    $token = $digest;
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_15_9($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = hash_hmac('sha256', $raw, $secret);
    $token = $digest;
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}
