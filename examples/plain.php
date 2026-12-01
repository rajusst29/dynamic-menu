<?php
require_once '../vendor/autoload.php';

use DynamicMenu\Menu;
use DynamicMenu\Renderers\PlainRenderer;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dynamic Menu Test</title>
</head>
<body>
    
    <h2>Plain Menu</h2>

    <?php 
        $file = __DIR__ . '/data/menu.json';
        echo Menu::fromJson($file)->render(new PlainRenderer());
    ?>
</body>
</html>