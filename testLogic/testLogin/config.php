<!-- Hằng số của dự án -->
<?php
// Đặt mặc định cho các biến nếu không có chỉ định
const _MODULE = "home";
const _ACTION = "dashboard";

// Kiểm tra dữ liệu truy cập có trái phép không
const _CODE = true;

// Thiết lập host
define('_WEB_HOST', 'http://' . $_SERVER['HTTP_HOST'] . "/project_manageUser");
define('_WEB_HOST_TEMPLATES', _WEB_HOST . '/templates');

// Thiết lập path
define('_WEB_PATH', __DIR__);
define('_WEB_PATH_TEMPLATES', _WEB_PATH . "/templates");

//Thông tin kết nối DB
const _HOST = 'localhost';
const _DB = 'project_manager'; // Tên DB
const _USER = 'root'; // Mặc định của xamp là ROOT và PASS là rỗng
const _PASS = '';   