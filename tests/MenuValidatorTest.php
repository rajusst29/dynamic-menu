<?php

declare(strict_types=1);

namespace DynamicMenu\Tests;

use PHPUnit\Framework\TestCase;
use DynamicMenu\Validators\MenuValidator;

final class MenuValidatorTest extends TestCase
{
    public function testValidMenuPassesValidation(): void
    {
        $menu = [
            [
                'title' => 'Home',
                'url' => '/',
            ],
        ];

        $this->assertTrue(
            MenuValidator::validate($menu)
        );
    }
}
