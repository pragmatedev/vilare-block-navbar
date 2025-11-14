<?php

namespace Vilare\Blocks;

use Vilare\Core\Blocks\Block;

class Navbar extends Block
{
    public function __construct()
    {
        $this->setId('navbar');
        $this->setTitle('Navbar');
        $this->setSchema(
            [
                'menu' => 'required|string',
                'items' => 'required|array',
            ]
        );
        $this->setData(
            [
                'menu' => 'header-primary',
                'items' => [],
            ]
        );
    }

    /**
     * @filter vilare_blocks_navbar_data
     */
    public function setItems(array $data): array
    {
        $data['items'] = $this->buildLinks($data['menu']);

        return $data;
    }

    private function buildLinks(string $menu): array
    {
        $index = [];

        foreach (wp_get_nav_menu_items($menu) as $item) {
            $index[$item->ID] = $item;
            $item->children = [];
        }

        $hierarchy = [];

        foreach ($index as $item) {
            if (empty($item->menu_item_parent)) {
                $hierarchy[] = $item;
            } elseif (isset($index[$item->menu_item_parent])) {
                $index[$item->menu_item_parent]->children[] = $item;
            }
        }

        return array_values(array_filter(array_map([$this, 'buildLink'], $hierarchy)));
    }

    private function buildLink(\WP_Post $item): array
    {
        $data = vilare()->validation()->validate(
            [
                'id' => $item->ID,
                'title' => ! empty($item->title) ? $item->title : '',
                'url' => ! empty($item->url) ? $item->url : '',
                'target' => ! empty($item->target) ? $item->target : '_self',
                'classes' => ! empty($item->classes) ? array_filter($item->classes) : [],
                'children' => ! empty($item->children) ? array_map([$this, 'buildLink'], $item->children) : [],
            ],
            [
                'id' => 'required|integer',
                'title' => 'required|string',
                'url' => 'required|string',
                'target' => 'required|string|in:_self,_blank,_parent,_top',
                'classes' => 'present|array',
                'classes.*' => 'string',
                'children' => 'present|array',
            ]
        );

        if (isset($item->type) && isset($item->object_id)) {
            switch ($item->type) {
                case 'post_type':
                    if (is_singular()) {
                        if ((int) get_queried_object_id() === (int) $item->object_id) {
                            $data['classes'][] = '-current';
                        }
                    }
                    break;
                case 'taxonomy':
                    if (is_tax()) {
                        if ((int) get_queried_object_id() === (int) $item->object_id) {
                            $data['classes'][] = '-current';
                        }
                    }
                    break;
            }
        }

        if (! empty($data['classes'])) {
            $data['classes'] = array_filter(array_unique($data['classes']));
        }

        return is_wp_error($data) ? [] : $data;
    }
}
