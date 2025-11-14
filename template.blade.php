<div
    {{
        $attributes
            ->class(['block-navbar'])
            ->merge([
                'x-data' => 'block_navbar',
            ])
    }}
>
    <a
        href="{{ home_url() }}"
        class="block-navbar__logo"
    >
        {{ esc_attr(bloginfo('name')) }}
    </a>

    <nav
        class="block-navbar__navigation"
        role="navigation"
        itemscope
        itemtype="https://schema.org/SiteNavigationElement"
    >
        <ul
            class="block-navbar__menu"
            role="menubar"
        >
            @foreach ($items as $item)
                <li
                    class="block-navbar__item"
                    role="presentation"
                >
                    <a
                        href="{{ $item['url'] }}"
                        target="{{ $item['target'] ?: '_self' }}"
                        @class(['block-navbar__link', ...$item['classes']])
                        role="menuitem"
                        itemprop="url"
                    >
                        <span itemprop="name">{{ $item['title'] }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </nav>
</div>
