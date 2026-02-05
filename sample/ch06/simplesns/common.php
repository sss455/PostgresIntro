<?php
require_once 'functions.php';
spl_autoload_register(function($name) {
    include __DIR__ . DIRECTORY_SEPARATOR . 'classes' . DIRECTORY_SEPARATOR . $name . '.php';
});
session_start();
$dbh = db_connect();
$csrf = new Csrf();
$input = new Input();
$errors = new Errors();
$login = new Login($dbh);
$template = new Template(__DIR__ . DIRECTORY_SEPARATOR . 'templates', [
    'login' => $login,
    'errors' => $errors,
    'csrf' => $csrf,
]);
