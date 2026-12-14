<?php
require_once '../vendor/autoload.php';

use DynamicMenu\Menu;

// '----- menu from Array -------';
$menu = [
    [
        'title'=>'Notice',
        'url'=>'notice.php',
    ],

    [
        'title'=>'Privacy Policy',
        'url'=>'privacy.php',
    ],
];
echo Menu::fromArray($menu)->render();

    
// '----- menu from config file -------';
$file = __DIR__ . '/data/menu.php';
if(is_file($file)){
echo Menu::fromConfig($file)->render(); // need to return object not an array;
}

// '----- menu from json file -------';
$file = __DIR__ . '/data/menu.json';
if(is_file($file)){
    echo Menu::fromJson($file)->render();
}
