<?php
declare(strict_types=1);

$_SERVER['HTTPS'] = 'on';
$_SERVER['HTTP_HOST'] = 'rombensonn.github.io';
$_SERVER['REQUEST_URI'] = '/gazel-service-domodedovo/';
$_SERVER['REQUEST_METHOD'] = 'GET';

ob_start();
include dirname(__DIR__) . '/index.php';
$html = ob_get_clean();

file_put_contents(dirname(__DIR__) . '/index.html', $html);
