<?php

namespace app\controllers;

defined('ROOTPATH') or exit('Access Denied!');

use app\core\Controller;

/**
 * Language controller
 */
class Language extends Controller
{
    public function index($lang = 'en')
    {
        set_language($lang);

        // Redirect back to the previous page if possible, else home
        $back = $_SERVER['HTTP_REFERER'] ?? ROOT;
        header("Location: " . $back);
        die;
    }

    public function set($lang = 'en')
    {
        set_language($lang);
        $back = $_SERVER['HTTP_REFERER'] ?? ROOT;
        header("Location: " . $back);
        die;
    }
}
