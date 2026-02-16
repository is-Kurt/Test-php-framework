<?php

define('BASE_DIR', $_SERVER['DOCUMENT_ROOT'] . DIRECTORY_SEPARATOR);

require_once BASE_DIR . 'core/Database.php';
require_once BASE_DIR . 'core/functions.php';
require_once BASE_DIR . 'core/Validator.php';

$db = new Database();

$userId = 1; //placeholder for logged in user
$user = $db->getUser($userId);