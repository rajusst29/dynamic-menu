<?php

namespace DynamicMenu\Renderers;

use DynamicMenu\RendererInterface;

class BootstrapRenderer implements RendererInterface
{
    public function render(array $menus): string
    {
        return $this->renderItems($menus);
    }

    private function renderItems(array $items): string
    {
        $html = '<ul class="navbar-nav">';

        foreach ($items as $item) {
            if (!empty($item['children'])) {
                $html .= '
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle"
                       href="#"
                       data-bs-toggle="dropdown">
                        ' . $item['title'] . '
                    </a>';

                $html .= '<ul class="dropdown-menu">';

                foreach ($item['children'] as $child) {
                    $html .= sprintf(
                        '<li><a class="dropdown-item" href="%s">%s</a></li>',
                        $child['url'],
                        $child['title']
                    );
                }

                $html .= '</ul>';
                $html .= '</li>';
            } else {
                $html .= sprintf(
                    '<li class="nav-item"><a class="nav-link" href="%s">%s</a></li>',
                    $item['url'],
                    $item['title']
                );
            }
        }

        $html .= '</ul>';

        return $html;
    }
}
