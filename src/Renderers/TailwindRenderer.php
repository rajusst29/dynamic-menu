<?php

namespace DynamicMenu\Renderers;

use DynamicMenu\RendererInterface;

class TailwindRenderer implements RendererInterface
{
    public function render(array $menus): string
    {
        return $this->renderItems($menus);
    }

    private function renderItems(array $items): string
    {
        $html = '<ul class="flex gap-6">';

        foreach ($items as $item) {
            $html .= '<li class="relative group">';

            $html .= sprintf(
                '<a href="%s" class="px-3 py-2 hover:text-blue-600">',
                $item['url'] ?? '#'
            );

            $html .= $item['title'];

            $html .= '</a>';

            if (!empty($item['children'])) {
                $html .= '<div class="hidden group-hover:block absolute bg-white shadow-lg">';

                $html .= $this->renderItems(
                    $item['children']
                );

                $html .= '</div>';
            }

            $html .= "</li>";
        }

        $html .= "</ul>";

        return $html;
    }
}
