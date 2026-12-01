<?php

namespace DynamicMenu;

interface RendererInterface
{
    public function render(array $menu): string;
}
