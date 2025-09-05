<?php
define('ENV', 'dev'); //ganti jadi prod saat deploy
$csspath = ENV === 'dev' ? '../src/css/output.css' : '../dist/css/style.min.css';
?>