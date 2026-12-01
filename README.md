# Dynamic Menu

A lightweight PHP package for building dynamic multi-level menus from arrays, JSON files, and PHP configuration files.

## Features

- Generate menus from PHP arrays
- Generate menus from JSON files
- Generate menus from PHP configuration files
- Unlimited nested menu support
- Plain HTML renderer
- Tailwind CSS renderer
- Bootstrap renderer
- PSR-4 compliant
- Composer installable

---

## Requirements

- PHP 8.3 or higher
- Composer

---

## Installation

```bash
composer require rajusst29/dynamic-menu
```

---

## Quick Start

```php
use DynamicMenu\Menu;

$menu = [
    [
        'title' => 'Home',
        'url' => '/',
    ],
];

echo Menu::fromArray($menu)->render();
```

---

## Menu Structure

```php
$menu = [
    [
        'title' => 'Home',
        'url' => '/',
    ],
    [
        'title' => 'Products',
        'url' => '#',
        'children' => [
            [
                'title' => 'Laptop',
                'url' => '/laptop',
            ],
            [
                'title' => 'Mobile',
                'url' => '/mobile',
            ],
        ],
    ],
];
```

---

## Load Menu From Array

```php
use DynamicMenu\Menu;

echo Menu::fromArray($menu)->render();
```

---

## Load Menu From Config File

### menu.php

```php
<?php

return [
    [
        'title' => 'Home',
        'url' => '/',
    ],
];
```

### Usage

```php
use DynamicMenu\Menu;

echo Menu::fromConfig('menu.php')->render();
```

---

## Load Menu From JSON File

### menu.json

```json
[
    {
        "title": "Home",
        "url": "/"
    }
]
```

### Usage

```php
use DynamicMenu\Menu;

echo Menu::fromJson('menu.json')->render();
```

---

## Renderers

### Plain HTML Renderer

```php
use DynamicMenu\Renderers\PlainRenderer;

echo Menu::fromConfig('menu.php')
    ->render(new PlainRenderer());
```

---

### Tailwind Renderer

Include Tailwind CSS:

```html
<script src="https://cdn.tailwindcss.com"></script>
```

Usage:

```php
use DynamicMenu\Renderers\TailwindRenderer;

echo Menu::fromConfig('menu.php')
    ->render(new TailwindRenderer());
```

---

### Bootstrap Renderer

Include Bootstrap CSS and JavaScript:

```html
<link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5/dist/css/bootstrap.min.css"
    rel="stylesheet">

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5/dist/js/bootstrap.bundle.min.js">
</script>
```

Usage:

```php
use DynamicMenu\Renderers\BootstrapRenderer;

echo Menu::fromConfig('menu.php')
    ->render(new BootstrapRenderer());
```

---

## Examples

Example files are available in:

```text
examples/
├── data/
│   ├── menu.php
│   └── menu.json
├── plain.php
├── tailwind.php
└── bootstrap.php
```

Run any example:

```bash
php examples/plain.php
```

```bash
php examples/tailwind.php
```

```bash
php examples/bootstrap.php
```

---

## Testing

Run PHPUnit tests:

```bash
vendor/bin/phpunit
```

---

## Coding Standards

Check coding standards:

```bash
vendor/bin/phpcs src tests
```

Automatically fix coding standard violations:

```bash
vendor/bin/phpcbf src tests
```

---

## Project Structure

```text
dynamic-menu/
├── src/
│   ├── JsonLoader.php
│   ├── Menu.php
│   ├── MenuValidator.php
│   ├── RendererInterface.php
│   └── Renderers/
│       ├── PlainRenderer.php
│       ├── TailwindRenderer.php
│       └── BootstrapRenderer.php
│
├── examples/
├── tests/
│
├── composer.json
├── phpunit.xml
├── phpcs.xml
└── README.md
```

---

## Current Features

✅ fromArray()

✅ fromConfig()

✅ fromJson()

✅ Menu Validation

✅ Plain Renderer

✅ Tailwind Renderer

✅ Bootstrap Renderer

✅ PHPUnit Support

✅ PHPCS Support

---

## Roadmap

- Database Menu Loader
- YAML Menu Loader
- Custom Renderer Support
- Icon Support
- Menu Item Attributes
- Laravel Integration

---

## License

MIT License

---

## Author

**Raju SST**

GitHub:

https://github.com/rajusst29

Repository:

https://github.com/rajusst29/dynamic-menu