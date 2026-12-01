<?php

namespace DynamicMenu\Renderers;

use DynamicMenu\RendererInterface;

class PlainRenderer implements RendererInterface
{
    public function render(array $menus): string
    {
        return $this->renderItems($menus);
    }

    private function renderItems(array $items): string
    {
        $html = "<ul>";

        foreach ($items as $item) {
            $html .= "<li>";

            $html .= sprintf(
                '<a href="%s">%s</a>',
                $item['url'] ?? '#',
                $item['title']
            );

            if (!empty($item['children'])) {
                $html .= $this->renderItems($item['children']);
            }

            $html .= "</li>";
        }

        $html .= "</ul>";

        return $html;
    }
}
