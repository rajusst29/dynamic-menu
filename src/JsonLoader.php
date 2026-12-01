<?php

namespace DynamicMenu;

//use DynamicMenu\Menu;
use Exception;

class JsonLoader
{
    public static function load(string $file): array
    {
        if (!file_exists($file)) {
                throw new Exception("Menu file not found: {$file}");
        }

        $json = file_get_contents($file);

        $menu = json_decode($json, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new Exception(json_last_error_msg());
        }

        return $menu;
    }
}
