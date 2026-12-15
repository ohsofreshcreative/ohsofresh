<?php

namespace App\Walkers;

use Walker_Nav_Menu;

class MobileDropdownWalker extends Walker_Nav_Menu
{
    /**
     * Kolejny numer pozycji głównego poziomu — steruje opóźnieniem animacji wejścia (--i).
     */
    private int $index = 0;

    /**
     * Starts the list before the elements are added.
     */
    public function start_lvl(&$output, $depth = 0, $args = null)
    {
        // Płynne zwijanie przez grid-template-rows (0fr ↔ 1fr), bez pluginu collapse.
        // Ukryte podmenu dostaje visibility: hidden, żeby jego linki nie łapały fokusu.
        $output .= "\n" . '<div class="grid transition-[grid-template-rows] duration-500 ease-[cubic-bezier(0.22,1,0.36,1)]" :class="open ? \'grid-rows-[1fr]\' : \'grid-rows-[0fr]\'">';
        $output .= '<ul class="min-h-0 overflow-hidden transition-[visibility] duration-500" :class="{ \'invisible\': !open }">' . "\n";
    }

    /**
     * Starts the element output.
     */
    public function start_el(&$output, $item, $depth = 0, $args = null, $id = 0)
    {
        $classes = (array) $item->classes;
        $has_children = in_array('menu-item-has-children', $classes, true);
        $is_current = (bool) array_intersect(['current-menu-item', 'current-menu-ancestor', 'current-menu-parent'], $classes);

        if ($depth === 0) {
            $output .= sprintf(
                '<li class="border-b border-white/10" style="--i: %d"%s>',
                $this->index++,
                $has_children ? ' x-data="{ open: false }"' : ''
            );

            $link_class = 'group flex w-full items-center justify-between gap-4 py-4 text-left font-header text-h4 !font-semibold transition-colors duration-300 '
                . ($is_current ? '!text-primary' : '!text-white hover:!text-primary');

            if ($has_children) {
                $output .= '<button type="button" @click="open = !open" :aria-expanded="open.toString()" class="' . $link_class . '">';
                $output .= '<span>' . esc_html($item->title) . '</span>';
                $output .= '<span class="grid size-9 shrink-0 place-items-center rounded-full border border-white/15 transition duration-300" :class="{ \'rotate-45 border-primary bg-primary !text-brand-body\': open }" aria-hidden="true">';
                $output .= '<svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14" /></svg>';
                $output .= '</span>';
                $output .= '</button>';
            } else {
                $output .= '<a href="' . esc_url($item->url) . '" class="' . $link_class . '"' . ($is_current ? ' aria-current="page"' : '') . '>';
                $output .= '<span>' . esc_html($item->title) . '</span>';
                $output .= '<svg class="size-5 shrink-0 -translate-x-2 opacity-0 transition duration-300 group-hover:translate-x-0 group-hover:opacity-100" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg>';
                $output .= '</a>';
            }

            return;
        }

        // Podmenu: mniejsze linki, z kreską przy aktualnej podstronie.
        $output .= '<li class="first:pt-1 last:pb-5"' . ($has_children ? ' x-data="{ open: false }"' : '') . '>';

        $sub_class = 'flex items-center gap-3 py-2 text-lg transition-colors duration-300 '
            . ($is_current ? '!text-primary' : '!text-white/70 hover:!text-primary');

        if ($has_children) {
            $output .= '<button type="button" @click="open = !open" :aria-expanded="open.toString()" class="' . $sub_class . ' w-full text-left">';
            $output .= esc_html($item->title);
            $output .= '<svg class="size-4 shrink-0 transition-transform duration-300" :class="{ \'rotate-180\': open }" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6" /></svg>';
            $output .= '</button>';
        } else {
            $output .= '<a href="' . esc_url($item->url) . '" class="' . $sub_class . '"' . ($is_current ? ' aria-current="page"' : '') . '>';
            $output .= '<span class="h-px w-4 shrink-0 bg-current opacity-40" aria-hidden="true"></span>';
            $output .= esc_html($item->title);
            $output .= '</a>';
        }
    }

    /**
     * Ends the element output, closing `<li>`.
     */
    public function end_el(&$output, $item, $depth = 0, $args = null)
    {
        $output .= "</li>\n";
    }

    /**
     * Ends the list of after the elements are added.
     */
    public function end_lvl(&$output, $depth = 0, $args = null)
    {
        $output .= "</ul></div>\n";
    }
}
