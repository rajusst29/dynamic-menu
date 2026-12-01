<?php

declare(strict_types=1);

namespace DynamicMenu;

use DynamicMenu\JsonLoader;
use DynamicMenu\Validators\MenuValidator;
use DynamicMenu\RendererInterface;
use DynamicMenu\Renderers\PlainRenderer;

class Menu
{
    private array $items = [];

    private function __construct(array $items)
    {
        $this->items = $items;
    }

    public function render(
        RendererInterface|null $renderer = null
    ): string {
        $renderer ??= new PlainRenderer();
        return $renderer->render($this->items);
    }

    public static function fromConfig(
        string $file,
    ): self {
        $menu = require $file;
        return self::fromArray($menu); // FOR Array Validation
    }

    public static function fromJson(
        string $file,
    ): self {
        $menu = JsonLoader::load($file);
        return self::fromArray($menu); // FOR Array Validation
    }

    public static function fromArray(array $menu): self
    {
        MenuValidator::validate($menu); // Array Validation
        return new self($menu); // return object to call render()
                                // here __construct() get called and array is passed
    }
}
