<?php
require_once '../vendor/autoload.php';

use DynamicMenu\Menu;
use DynamicMenu\Renderers\TailwindRenderer;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TailwindCSS Menu Test</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
    <header class="bg-gray-300 p-6">
    <?php 
            $file = __DIR__ . '/data/menu.json';
            echo Menu::fromJson($file)->render(new TailwindRenderer());
    ?>
    </header>
</body>
</html>