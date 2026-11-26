<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

date_default_timezone_set('Asia/Ho_Chi_Minh');

require_once __DIR__ . '/core/Database.php';
require_once __DIR__ . '/core/Model.php';
require_once __DIR__ . '/core/Language.php';
require_once __DIR__ . '/core/Helper.php';
require_once __DIR__ . '/core/Upload.php';
require_once __DIR__ . '/core/Controller.php';
require_once __DIR__ . '/core/Router.php';

Language::init();

require_once __DIR__ . '/core/Reminder.php';
Reminder::run();

Router::dispatch();
