<?php
$routes['default']='home';
$routes['trang-chu'] = 'home';
$routes['san-pham'] = 'product';
$routes['dang-nhap'] = 'account/login';
$routes['dang-ky'] = 'account/register';
$routes['quen-mat-khau'] = 'account/forgot';
$routes['dat-lai-mat-khau'] = 'account/reset';
$routes['trang-chu/(.+)'] = 'product/index/$1';
