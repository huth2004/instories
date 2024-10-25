<?php
require_once '../bootstrap.php';
use App\Events\FriendEvent;

$event = new FriendEvent();
$event->start();