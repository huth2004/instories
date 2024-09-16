<?php
$routes['default']='home';
$routes['trang-chu'] = 'home';
$routes['san-pham'] = 'product';
$routes['trang-chu/(.+)'] = 'product/index/$1';
