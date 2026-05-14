<?php
define('_DIR_ROOT', __DIR__);
// Load env loader early
require_once _DIR_ROOT . '/../utils/env_loader.php';

// đặt lại gio VN
date_default_timezone_set('Asia/Ho_Chi_Minh');


//Handle http root
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";

// Hỗ trợ nhận diện HTTPS khi chạy qua Proxy (như Ngrok)
if (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] == 'https') {
    $protocol = 'https://';
}

$web_root = $protocol . $_SERVER['HTTP_HOST'];

// Lấy thư mục hiện tại của project
$folder = str_replace(strtolower($_SERVER['DOCUMENT_ROOT']), '', strtolower(str_replace('\\', '/', realpath(_DIR_ROOT . '/..'))));
$web_root .= $folder;

define('_WEB_ROOT', $web_root);

//session init;
require_once './app/core/Session.php';
require_once './app/core/Cookie.php';
Session::init();

// Load thu vien
require 'vendor/autoload.php';


//AutoloadFile config 
$directoryConfigs = './configs';
if (is_dir($directoryConfigs)) {
    $files = scandir($directoryConfigs);
    foreach ($files as $file) {
        if (is_file($directoryConfigs . '/' . $file)) {
            require_once($directoryConfigs . '/' . $file);
        }
    }
}

// Load service provider class
require_once './app/core/dataShare/ServiceProvider.php';
require_once './app/core/dataShare/ViewShare.php'; //Load view Share

//Middleware
require_once './app/core/Middlewares.php';
require_once './app/middlewares/JWT.php';

//Route
require_once './app/core/Route.php';

// Kiểm tra cơ sở dữ liệu hợp lệ và kết nối
if (!empty($config['database'])) {
    $dbConfig = array_filter($config['database']);
    if (!empty($dbConfig)) {
        require_once './app/core/database/Connection.php';
        require_once './app/core/database/QueryBuilder.php';
        require_once './app/core/database/Database.php';
        require_once './app/core/database/DBShare.php';
    }
}


require_once './app/core/App.php'; //Load App
require_once './app/core/database/BaseModel.php'; // Load basemodel
require_once './app/core/Controller.php'; // Load controller
require_once './app/core/Request.php'; // Load Request
require_once './app/core/Response.php'; // Load Response



//AutoloadFile utils
$directoryUtils = './utils';
if (is_dir($directoryUtils)) {
    $files = scandir($directoryUtils);
    foreach ($files as $file) {
        if (is_file($directoryUtils . '/' . $file)) {
            require_once($directoryUtils . '/' . $file);
        }
    }
}
