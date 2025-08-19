<?php defined('_BASEPATH') or die('Hacking Attempt!');

$APP_ROOT = '../views';

define('_DIR', $APP_ROOT . '/');
define('_view', $APP_ROOT . '/');
define('_basepath', $APP_ROOT . '/base/');


function _load($file)
{
    include _DIR . $file . '.php';
    return true;
}
