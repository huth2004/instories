<?php
namespace App\Core;
abstract class Event {
    public function __construct() {
        header('X-Accel-Buffering: no');
        header('Content-Type: text/event-stream');
        header('Cache-Control: no-cache');
        header('Connection: keep-alive');
    }

    public abstract function handle();

    public function start() {
        while (true) {
            $this->handle();

            // Thêm điều kiện để tránh vòng lặp vô hạn
            if (connection_aborted()) {
                break;
            }
            sleep(0.1); // Kiểm tra mỗi 0.1 giây
        }
    }
}