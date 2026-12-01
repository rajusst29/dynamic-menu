<?php
require_once '../vendor/autoload.php';

use DynamicMenu\Menu;
use DynamicMenu\Renderers\BootstrapRenderer;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bootstrap Menu Test</title>
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet">
</head>
<body>
    
    <nav class="navbar navbar-expand-lg bg-light">
    <div class="container">

    <?php 
            $file = __DIR__ . '/data/menu.json';
            echo Menu::fromJson($file)->render(new BootstrapRenderer());
    ?>

    </div>
    </nav>

    <script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js">
</script>

</body>
</html>