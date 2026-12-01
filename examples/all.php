<?php
require_once __DIR__ . '/vendor/autoload.php';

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
$file = __DIR__ . '/examples/data/menu.php';
echo Menu::fromConfig($file)->render(); // need to return object not an array;


// '----- menu from json file -------';
$file = __DIR__ . '/examples/data/menu.json';
echo Menu::fromJson($file)->render();