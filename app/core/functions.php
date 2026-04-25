<?php

// deny acess to app files and folders access.
defined('ROOTPATH') or exit('Access Denied!');

use app\models\Session;
use app\models\Image;

/** check which php extensions are required **/
check_extensions();
function check_extensions()
{

    $required_extensions = [

        'gd',
        'mysqli',
        'pdo_mysql',
        'pdo_sqlite',
        'curl',
        'fileinfo',
        'intl',
        'exif',
        'mbstring',
    ];

    $not_loaded = [];

    foreach ($required_extensions as $ext) {

        if (!extension_loaded($ext)) {
            $not_loaded[] = $ext;
        }
    }

    if (!empty($not_loaded)) {
        show("Please load the following extensions in your php.ini file: <br>" . implode("<br>", $not_loaded));
        die;
    }
}


function show($stuff)
{
    echo "<pre>";
    print_r($stuff);
    echo "</pre>";
}

function esc($str)
{
    return htmlspecialchars($str);
}

function redirect($path)
{
    header("Location: " . ROOT . "/" . $path);
    die;
}
function redirectadmin($path)
{
    header("Location: " . ROOTADMIN . "/" . $path);
    die;
}
function redirectcaseworker($path)
{
    header("Location: " . ROOTCASEWORKERS . "/" . $path);
    die;
}

/** load image. if not exist, load placeholder **/
function get_image(mixed $file = '', string $type = 'post'): string
{

    $file = $file ?? '';
    if (file_exists($file)) {
        return ROOT . "/" . $file;
    }

    if ($type == 'user') {
        return ROOT . "/assets/images/user.webp";
    } else {
        return ROOT . "/assets/images/no_image.jpg";
    }

}


/** returns pagination links **/
function get_pagination_vars(): array
{
    $vars = [];
    $vars['page'] = $_GET['page'] ?? 1;
    $vars['page'] = (int) $vars['page'];
    $vars['prev_page'] = $vars['page'] <= 1 ? 1 : $vars['page'] - 1;
    $vars['next_page'] = $vars['page'] + 1;

    return $vars;
}


/** saves or displays a saved message to the user **/
function message(string $msg = null, bool $clear = false)
{
    $ses = new Session();

    if (!empty($msg)) {
        $ses->set('message', $msg);
    } elseif (!empty($ses->get('message'))) {

        $msg = $ses->get('message');

        if ($clear) {
            $ses->pop('message');
        }
        return $msg;
    }

    return false;
}

/** return URL variables **/
function URL($key): mixed
{
    $URL = $_GET['url'] ?? 'home';
    $URL = explode("/", trim($URL, "/"));

    switch ($key) {
        case 'page':
        case 0:
            return $URL[0] ?? null;
            break;
        case 'section':
        case 'slug':
        case 1:
            return $URL[1] ?? null;
            break;
        case 'action':
        case 2:
            return $URL[2] ?? null;
            break;
        case 'id':
        case 3:
            return $URL[3] ?? null;
            break;
        default:
            return null;
            break;
    }

}


/** displays input values after a page refresh **/
function old_checked(string $key, string $value, string $default = ""): string
{

    if (isset($_POST[$key])) {
        if ($_POST[$key] == $value) {
            return ' checked ';
        }
    } else {

        if ($_SERVER['REQUEST_METHOD'] == "GET" && $default == $value) {
            return ' checked ';
        }
    }

    return '';
}


function old_value(string $key, mixed $default = "", string $mode = 'post'): mixed
{
    $POST = ($mode == 'post') ? $_POST : $_GET;
    if (isset($POST[$key])) {
        return $POST[$key];
    }

    return $default;
}

function old_select(string $key, mixed $value, mixed $default = "", string $mode = 'post'): mixed
{
    $POST = ($mode == 'post') ? $_POST : $_GET;
    if (isset($POST[$key])) {
        if ($POST[$key] == $value) {
            return " selected ";
        }
    } elseif ($default == $value) {
        return " selected ";
    }

    return "";
}

/** returns a user readable date format **/
function get_date($date)
{
    return date("jS M, Y", strtotime($date));
}


/** comverts image paths from relative to absolute **/
function add_root_to_images($contents)
{

    preg_match_all('/<img[^>]+>/', $contents, $matches);
    if (is_array($matches) && count($matches) > 0) {

        foreach ($matches[0] as $match) {

            preg_match('/src="[^"]+/', $match, $matches2);
            if (!strstr($matches2[0], 'http')) {

                $contents = str_replace($matches2[0], 'src="' . ROOT . '/' . str_replace('src="', "", $matches2[0]), $contents);
            }
        }

    }

    return $contents;
}

/** converts images from text editor content to actual files **/
function remove_images_from_content($content, $folder = "uploads/")
{

    if (!file_exists($folder)) {
        mkdir($folder, 0777, true);
        file_put_contents($folder . "index.php", "Access Denied!");
    }

    //remove images from content
    preg_match_all('/<img[^>]+>/', $content, $matches);
    $new_content = $content;

    if (is_array($matches) && count($matches) > 0) {

        $image_class = new Image();
        foreach ($matches[0] as $match) {

            if (strstr($match, "http")) {
                //ignore images with links already
                continue;
            }

            // get the src
            preg_match('/src="[^"]+/', $match, $matches2);

            // get the filename
            preg_match('/data-filename="[^\"]+/', $match, $matches3);

            if (strstr($matches2[0], 'data:')) {

                $parts = explode(",", $matches2[0]);
                $basename = $matches3[0] ?? 'basename.jpg';
                $basename = str_replace('data-filename="', "", $basename);

                $filename = $folder . "img_" . sha1(rand(0, 9999999999)) . $basename;

                $new_content = str_replace($parts[0] . "," . $parts[1], 'src="' . $filename, $new_content);
                file_put_contents($filename, base64_decode($parts[1]));

                //resize image
                $image_class->resize($filename, 1000);
            }

        }
    }

    return $new_content;

}

/** deletes images from text editor content **/
function delete_images_from_content(string $content, string $content_new = ''): void
{

    //delete images from content
    if (empty($content_new)) {

        preg_match_all('/<img[^>]+>/', $content, $matches);

        if (is_array($matches) && count($matches) > 0) {
            foreach ($matches[0] as $match) {

                preg_match('/src="[^"]+/', $match, $matches2);
                $matches2[0] = str_replace('src="', "", $matches2[0]);

                if (file_exists($matches2[0])) {
                    unlink($matches2[0]);
                }

            }
        }
    } else {

        //compare old to new and delete from old what inst in the new
        preg_match_all('/<img[^>]+>/', $content, $matches);
        preg_match_all('/<img[^>]+>/', $content_new, $matches_new);

        $old_images = [];
        $new_images = [];

        /** collect old images **/
        if (is_array($matches) && count($matches) > 0) {
            foreach ($matches[0] as $match) {

                preg_match('/src="[^"]+/', $match, $matches2);
                $matches2[0] = str_replace('src="', "", $matches2[0]);

                if (file_exists($matches2[0])) {
                    $old_images[] = $matches2[0];
                }

            }
        }

        /** collect new images **/
        if (is_array($matches_new) && count($matches_new) > 0) {
            foreach ($matches_new[0] as $match) {

                preg_match('/src="[^"]+/', $match, $matches2);
                $matches2[0] = str_replace('src="', "", $matches2[0]);

                if (file_exists($matches2[0])) {
                    $new_images[] = $matches2[0];
                }

            }
        }


        /** compare and delete all that dont appear in the new array **/
        foreach ($old_images as $img) {

            if (!in_array($img, $new_images)) {

                if (file_exists($img)) {
                    unlink($img);
                }
            }
        }
    }

}

//html headermainnav render function
function renderpublicHeader()
{
    // Define the path to the footer file
    $publicheader = '../app/views/publicviews/publicpartials/publicheader.view.php';

    // Check if the file exists before including it
    if (file_exists($publicheader)) {
        include($publicheader);
    } else {
        echo "Footer file not found: " . $publicheader;
    }
}

function renderpublicFooter()
{
    // Define the path to the footer file
    $publicfooter = '../app/views/publicviews/publicpartials/publicfooter.view.php';

    // Check if the file exists before including it
    if (file_exists($publicfooter)) {
        include($publicfooter);
    } else {
        echo "Footer file not found: " . $publicfooter;
    }
}
function renderpublicNav()
{
    // Define the path to the footer file
    $publicnav = '../app/views/publicviews/publicpartials/publicnav.view.php';

    // Check if the file exists before including it
    if (file_exists($publicnav)) {
        include($publicnav);
    } else {
        echo "Navigation file not found: " . $publicnav;
    }
}

function rendercaseworkerHeader()
{
    // Define the path to the header file
    $caseworkerheader = '../app/views/caseworkersviews/caseworkerpartials/caseworkerheader.view.php';

    // Check if the file exists before including it
    if (file_exists($caseworkerheader)) {
        include($caseworkerheader);
    } else {
        echo "Header file not found: " . $caseworkerheader;
    }
}
function rendercaseworkerNav()
{
    // Define the path to the nav file
    $caseworkernav = '../app/views/caseworkersviews/caseworkerpartials/caseworkernav.view.php';

    // Check if the file exists before including it
    if (file_exists($caseworkernav)) {
        include($caseworkernav);
    } else {
        echo "Navigation file not found: " . $caseworkernav;
    }
}
function rendercaseworkerTopNavnotsignedin()
{
    // Define the path to the top nav file
    $caseworkertopnavnotsignedin = '../app/views/caseworkersviews/caseworkerpartials/caseworkernotsignedintopnav.view.php';

    // Check if the file exists before including it
    if (file_exists($caseworkertopnavnotsignedin)) {
        include($caseworkertopnavnotsignedin);
    } else {
        echo "Top Navigation file not found: " . $caseworkertopnavnotsignedin;
    }
}
function renderorganizationNav()
{
    // Define the path to the organization nav file
    $organizationnav = '../app/views/caseworkersviews/caseworkerpartials/organizationnav.view.php';

    // Check if the file exists before including it
    if (file_exists($organizationnav)) {
        include($organizationnav);
    } else {
        echo "Organization Navigation file not found: " . $organizationnav;
    }
}

function rendercaseworkerFooter()
{
    // Define the path to the footer file
    $caseworkerfooter = '../app/views/caseworkersviews/caseworkerpartials/caseworkerfooter.view.php';

    // Check if the file exists before including it
    if (file_exists($caseworkerfooter)) {
        include($caseworkerfooter);
    } else {
        echo "Footer file not found: " . $caseworkerfooter;
    }
}


/** Admin Header Rendering Function **/
function renderadminHeader()
{
    // Define the path to the header file
    $adminheader = '../app/views/adminviews/adminpartials/adminheader.view.php';

    // Check if the file exists before including it
    if (file_exists($adminheader)) {
        include($adminheader);
    } else {
        echo "Header file not found: " . $adminheader;
    }
}
function renderadminNav()
{
    // Define the path to the nav file
    $adminnav = '../app/views/adminviews/adminpartials/adminnav.view.php';

    // Check if the file exists before including it
    if (file_exists($adminnav)) {
        include($adminnav);
    } else {
        echo "Navigation file not found: " . $adminnav;
    }
}
function renderadmintopNav()
{
    // Define the path to the nav file
    $admintnav = '../app/views/adminviews/adminpartials/admintopnav.view.php';

    // Check if the file exists before including it
    if (file_exists($admintnav)) {
        include($admintnav);
    } else {
        echo "Top Navigation file not found: " . $admintnav;
    }
}
function renderadminFooter()
{
    // Define the path to the footer file
    $adminfooter = '../app/views/adminviews/adminpartials/adminfooter.view.php';

    // Check if the file exists before including it
    if (file_exists($adminfooter)) {
        include($adminfooter);
    } else {
        echo "Footer file not found: " . $adminfooter;
    }
}


/** Language translation support **/
function load_language()
{
    $ses = new app\models\Session();
    $lang = $ses->get('LANGUAGE', 'en');

    $file = "../app/languages/" . $lang . ".php";
    if (file_exists($file)) {
        $GLOBALS['LANGUAGE_DATA'] = include $file;
    } else {
        $GLOBALS['LANGUAGE_DATA'] = include "../app/languages/en.php";
    }
}

function __($key, $default = '')
{
    if (isset($GLOBALS['LANGUAGE_DATA'][$key])) {
        return $GLOBALS['LANGUAGE_DATA'][$key];
    }

    return !empty($default) ? $default : $key;
}

function set_language($lang)
{
    $ses = new app\models\Session();
    $ses->set('LANGUAGE', $lang);
}