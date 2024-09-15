<?php  
    session_start();
    require_once 'config.php';
    require_once 'includes/connect.php';
    require_once 'includes/databases.php';
    require_once 'includes/session.php';

    // Thư viện phpmailer
    require_once 'includes/phpmailer/Exception.php';
    require_once 'includes/phpmailer/PHPMailer.php';
    require_once 'includes/phpmailer/SMTP.php';

    require_once 'includes/functions.php';

    $modules = _MODULE;
    $action = _ACTION;

    // Kiểm tra xem modules có tồn tại không
    if (!empty($_GET['modules']))
    {
        // Điều kiện modules là string
        if (is_string($_GET['modules']))
        {
            $modules = trim($_GET['modules']);
        }
    }

    if (!empty($_GET['action']))
    {
        // Điều kiện action là string
        if (is_string($_GET['action']))
        {
            $action = trim($_GET['action']);
        }
    }

    $path = 'modules/'.$modules."/".$action.".php";

    // Kiểm tra file có tồn tại không
    if (file_exists($path))
        require_once($path);
    else
        require_once 'modules/error/404.php';