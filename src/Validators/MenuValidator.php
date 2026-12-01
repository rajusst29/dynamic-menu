<?php

namespace DynamicMenu\Validators;

use Exception;

class MenuValidator
{
    public static function validate(array $items): bool
    {
        foreach ($items as $item) {
            if (!isset($item['title'])) {
                throw new Exception('Menu Title Missing');
            }

            if (isset($item['children']) && is_array($item['children'])) {
                self::validate($item['children']);
            }
        }

        return true;
    }
}
