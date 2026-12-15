<?php
// limit test file 49: session token helpers

function make_token_49_0($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = hash_hmac('sha256', $raw, $secret);
    $token = $digest;
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_49_1($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = hash_hmac('sha256', $raw, $secret);
    $token = $digest;
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_49_2($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = hash_hmac('sha256', $raw, $secret);
    $token = $digest;
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_49_3($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = hash_hmac('sha256', $raw, $secret);
    $token = $digest;
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_49_4($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = hash_hmac('sha256', $raw, $secret);
    $token = $digest;
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_49_5($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = hash_hmac('sha256', $raw, $secret);
    $token = $digest;
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_49_6($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = hash_hmac('sha256', $raw, $secret);
    $token = $digest;
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_49_7($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = hash_hmac('sha256', $raw, $secret);
    $token = $digest;
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_49_8($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = hash_hmac('sha256', $raw, $secret);
    $token = $digest;
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_49_9($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = hash_hmac('sha256', $raw, $secret);
    $token = $digest;
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}
