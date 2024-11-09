<?php
require_once '../bootstrap.php';
use App\Events\ProfileEvent;

$event = new ProfileEvent();
$event->start();