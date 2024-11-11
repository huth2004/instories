<?php

// Chuyển hướng
function redirect($location, array $data = [])
{
    foreach ($data as $key => $value) {
        $_SESSION[$key] = $value;
    }

    header('Location: ' . $location, true, 302);
    exit();
}

// Đọc và xóa một biến trong $_SESSION
function session_get_once($name, $default = null)
{
    $value = $default;
    if (isset($_SESSION[$name])) {
        $value = $_SESSION[$name];
        unset($_SESSION[$name]);
    }
    return $value;
}

// XSS prevention
function e($string)
{
    return htmlspecialchars($string);
}

function isLogin()
{
    return isset($_SESSION['user_id']);
}

// Tính thời gian trôi qua
function timeAgo($datetime, $full = false) {
    $now = new DateTime;
    $ago = new DateTime($datetime);
    $diff = $now->diff($ago);

    $diff->w = floor($diff->d / 7);
    $diff->d -= $diff->w * 7;

    $string = [
        'y' => 'năm',
        'm' => 'tháng',
        'w' => 'tuần',
        'd' => 'ngày',
        'h' => 'giờ',
        'i' => 'phút',
        's' => 'giây',
    ];
    foreach ($string as $k => &$v) {
        if ($diff->$k) {
            $v = $diff->$k . ' ' . $v . ($diff->$k > 1 ? '' : '');
        } else {
            unset($string[$k]);
        }
    }

    if (!$full) $string = array_slice($string, 0, 1);
    return $string ? implode(', ', $string) . ' trước' : 'Vừa xong';
}

// Định dạng ngày tháng
function formatDate($datetime)
{
    $date = new DateTime($datetime);

    // Mapping các ngày trong tuần từ tiếng Anh sang tiếng Việt
    $weekdays = [
        'Monday'    => 'Thứ Hai',
        'Tuesday'   => 'Thứ Ba',
        'Wednesday' => 'Thứ Tư',
        'Thursday'  => 'Thứ Năm',
        'Friday'    => 'Thứ Sáu',
        'Saturday'  => 'Thứ Bảy',
        'Sunday'    => 'Chủ Nhật',
    ];

    // Mapping các tháng từ tiếng Anh sang số
    $months = [
        'January'   => '1',
        'February'  => '2',
        'March'     => '3',
        'April'     => '4',
        'May'       => '5',
        'June'      => '6',
        'July'      => '7',
        'August'    => '8',
        'September' => '9',
        'October'   => '10',
        'November'  => '11',
        'December'  => '12',
    ];

    // Lấy tên ngày trong tuần bằng tiếng Anh và chuyển đổi sang tiếng Việt
    $weekdayEng = $date->format('l'); // Full day name in English
    $weekdayVn = isset($weekdays[$weekdayEng]) ? $weekdays[$weekdayEng] : $weekdayEng;

    // Lấy ngày, tháng và năm
    $day   = $date->format('j');   // Day of the month without leading zeros
    $monthEng = $date->format('F'); // Full month name in English
    $monthVn = isset($months[$monthEng]) ? $months[$monthEng] : $monthEng;
    $year  = $date->format('Y');

    // Lấy thời gian (giờ và phút)
    $time  = $date->format('H:i'); // 24-hour format

    return "{$weekdayVn}, {$day} tháng {$monthVn}, {$year} lúc {$time}";
}

// Định dạng số
function formatNumber($number) {
    $suffixes = ['', 'K', 'M', 'B', 'T'];
    $base = 1000;
    $suffixIndex = 0;

    if ($number < $base) {
        return (string)$number;
    }

    while ($number >= $base && $suffixIndex < count($suffixes) - 1) {
        $number /= $base;
        $suffixIndex++;
    }

    return round($number, 1) . $suffixes[$suffixIndex];
}

