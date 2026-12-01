<?php

declare(strict_types=1);

namespace DynamicMenu\Tests;

use PHPUnit\Framework\TestCase;
use DynamicMenu\JsonLoader;

final class JsonLoaderTest extends TestCase
{
    public function testCanLoadJsonFile(): void
    {
        $menu = JsonLoader::load(
            __DIR__ . '/../examples/data/menu.json'
        );

        $this->assertIsArray($menu);
    }
}
