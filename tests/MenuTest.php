<?php

declare(strict_types=1);

namespace DynamicMenu\Tests;

use PHPUnit\Framework\TestCase;
use DynamicMenu\Menu;

final class MenuTest extends TestCase
{
    public function testFromArrayReturnsMenuObject(): void
    {

        $menu = [
            [
                'title' => 'Home',
                'url' => '/'
            ]
        ];

        $result = Menu::fromArray($menu);

        $this->assertInstanceOf(
            Menu::class,
            $result
        );
    }

    // Test render()
    public function testCanRenderMenu(): void
    {
        $menu = [
            [
                'title' => 'Home',
                'url' => '/'
            ]
        ];

        $html = Menu::fromArray($menu)
            ->render();

        $this->assertStringContainsString(
            'Home',
            $html
        );
    }

    public function testCanRenderNestedMenu(): void
    {
        $menu = [
            [
                'title' => 'Products',
                'url' => '#',
                'children' => [
                    [
                        'title' => 'Laptop',
                        'url' => '/laptop',
                    ],
                ],
            ],
        ];

        $html = Menu::fromArray($menu)->render();

        $this->assertStringContainsString(
            'Laptop',
            $html
        );
    }
}
