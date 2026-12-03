<?php

$sessionFolder = __DIR__ . '/../sessions';
if (!is_dir($sessionFolder)) {
    mkdir($sessionFolder);
}
session_save_path($sessionFolder);
session_start();
require_once __DIR__ . '/../database.php';

function escape($value)
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function field($name)
{
    $value = $_POST[$name] ?? '';
    return is_string($value) ? $value : '';
}

function redirect($page)
{
    header('Location: ' . $page, true, 303);
    exit;
}

function checkForm()
{
    if (!hash_equals($_SESSION['form_token'], field('token'))) {
        http_response_code(400);
        exit('Please go back and reload the form.');
    }
}

$_SESSION['form_token'] ??= bin2hex(random_bytes(32));
