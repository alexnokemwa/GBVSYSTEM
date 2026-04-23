<?php

// deny acess to app files and folders access.
defined('ROOTPATH') or exit('Access Denied!');
if ($_SERVER['SERVER_NAME'] === 'localhost') {
    //database config
    define('DBNAME', 'gbvsystem');
    define('DBHOST', 'localhost');
    define('DBUSER', 'root');
    define('DBPASS', '');
    define('DBDRIVER', '');
    //asserts loading cnfig
    define('ROOT', 'http://localhost/GBVSYSTEM/public');
    define('ROOTCASEWORKERS', 'http://localhost/GBVSYSTEM/caseworkers');
    define('ROOTADMIN', 'http://localhost/GBVSYSTEM/admin');

} else {
    define('DBNAME', 'gbvsystem');
    define('DBHOST', 'localhost');
    define('DBUSER', 'root');
    define('DBPASS', '');
    define('DBDRIVER', '');
    define('ROOT', 'http://www.website.com');
    define('ROOTCASEWORKERS', 'http://www.website.com/caseworkers');
    define('ROOTADMIN', 'http://www.website.com/admin');
}

define('APP_NAME', 'GBV Support Kenya');
define('APP_DESCRIPTION', 'A confidential and secure platform for GBV survivors in Kenya to report incidents, access support services, and connect with resources. Our mission is to empower survivors, raise awareness, and contribute to the Fight against Gender-Based Violence in Kenya.');
define('APP_CASEWORKERNAME', 'GBV Case Workers');
define('APP_CASEWORKERDESCRIPTION', 'A confidential and secure platform for GBV case workers in Kenya to manage cases, access resources, and connect with survivors. Our mission is to empower case workers, raise awareness, and contribute to the Fight against Gender-Based Violence in Kenya.');
//true shows errors
define('DEBUG', true);

/** Email Configuration **/
define('EMAIL_FROM', 'noreply@gbvsupport.ke');
define('EMAIL_FROM_NAME', 'GBV Support Kenya');
