<?php
// limit test file 20: session token helpers

function make_token_20_0($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = hash_hmac('sha256', $raw, $secret);
    $token = $digest;
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_20_1($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = hash_hmac('sha256', $raw, $secret);
    $token = $digest;
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_20_2($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = hash_hmac('sha256', $raw, $secret);
    $token = $digest;
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_20_3($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = hash_hmac('sha256', $raw, $secret);
    $token = $digest;
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_20_4($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = hash_hmac('sha256', $raw, $secret);
    $token = $digest;
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_20_5($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = hash_hmac('sha256', $raw, $secret);
    $token = $digest;
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_20_6($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = hash_hmac('sha256', $raw, $secret);
    $token = $digest;
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_20_7($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = hash_hmac('sha256', $raw, $secret);
    $token = $digest;
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_20_8($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = hash_hmac('sha256', $raw, $secret);
    $token = $digest;
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_20_9($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = hash_hmac('sha256', $raw, $secret);
    $token = $digest;
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}
