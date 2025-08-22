<?php
require_once __DIR__ . '/vendor/autoload.php';

setcookie('X-JWT-SESSION', 'LOGOUT');

header('Location: /login.php');