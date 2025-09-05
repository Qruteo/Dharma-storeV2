<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

define('BASE_URL', dirname(__DIR__) . '/public/');
define('STYLE_URL', dirname(__DIR__) .'\public\assets\css\output.css');
define('COMPONENTS_URL', dirname(__DIR__) . '/components/');

session_start();
?>