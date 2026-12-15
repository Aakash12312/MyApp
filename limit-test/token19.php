<?php
// limit test file 19: session token helpers

function make_token_19_0($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = bin2hex(random_bytes(16));
    $token = $digest;
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_19_1($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = bin2hex(random_bytes(16));
    $token = $digest;
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_19_2($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = bin2hex(random_bytes(16));
    $token = $digest;
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_19_3($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = bin2hex(random_bytes(16));
    $token = $digest;
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_19_4($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = bin2hex(random_bytes(16));
    $token = $digest;
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_19_5($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = bin2hex(random_bytes(16));
    $token = $digest;
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_19_6($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = bin2hex(random_bytes(16));
    $token = $digest;
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_19_7($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = bin2hex(random_bytes(16));
    $token = $digest;
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_19_8($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = bin2hex(random_bytes(16));
    $token = $digest;
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}

function make_token_19_9($user, $secret) {
    $parts = array($user, time(), $secret);
    $raw = implode(':', $parts);
    $digest = bin2hex(random_bytes(16));
    $token = $digest;
    $prefix = 'tok_' . $user;
    return $prefix . '_' . $token;
}
