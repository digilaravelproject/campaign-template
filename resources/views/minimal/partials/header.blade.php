@php
    $isHome = $isHome ?? false;
    $headerClasses = $isHome
        ? 'header-full_width-main header-overlay show_action_text-icon'
        : 'header-full_width-main show_action_text-icon';
    $wrapperClasses = $isHome
        ? 'header_wrapper is_sticky header_hover_fill color-scheme-4'
        : 'header_wrapper is_sticky sticky_header color-scheme-4';
@endphp

<!-- Announcement Bar -->
<div class="announcement_bar_wrapper color-scheme-1" id="AnnouncementBar" data-theme-section-id="theme-header">
    <div class="announcement_bar_box full_width">
        <div class="announcement_bar_inner">
            <div class="container">
                <div class="announcement_bar_slider" style="text-align:center;">
                    <p class="small-text" style="margin:0;color:var(--color-text);font-size:1.3rem;line-height:1.6;">
                        <strong style="font-weight:700;">END OF SEASON SALE:</strong> Get 15% OFF —
                        <a href="{{ route('minimal.collection', 'end-of-season-sale') }}" style="color:var(--color-link);font-weight:700;text-decoration:underline;text-underline-offset:3px;">Shop Now</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Main Header -->
<div class="main-header-section" data-theme-section-id="theme-header">
    <main-header class="{{ $headerClasses }}" style="--top-spacing: 0px;">
        <div class="{{ $wrapperClasses }}" data-minimal-header>
            <div class="container header-full_width">
                <div class="header_inner logo-left nav_align--center">
                    <!-- Mobile/Tablet 4-Square Menu Trigger -->
                    <button
                        id="mobile_menu_drawer_btn"
                        class="mobile_menu_trigger_btn drawer_open_btn"
                        aria-label="Open menu"
                        data-drawer="mobile_menu_drawer"
                        type="button"
                    >
                        <div class="svg_wrapper">
                            <svg clip-rule="evenodd" fill-rule="evenodd" height="32" stroke-linejoin="round" stroke-miterlimit="2" viewBox="0 0 32 32" width="32" xmlns="http://www.w3.org/2000/svg"><g transform="translate(-240 -336)"><path d="m255 356c0-.796-.316-1.559-.879-2.121-.562-.563-1.325-.879-2.121-.879-1.986 0-5.014 0-7 0-.796 0-1.559.316-2.121.879-.563.562-.879 1.325-.879 2.121v7c0 .796.316 1.559.879 2.121.562.563 1.325.879 2.121.879h7c.796 0 1.559-.316 2.121-.879.563-.562.879-1.325.879-2.121zm15 0c0-.796-.316-1.559-.879-2.121-.562-.563-1.325-.879-2.121-.879-1.986 0-5.014 0-7 0-.796 0-1.559.316-2.121.879-.563.562-.879 1.325-.879 2.121v7c0 .796.316 1.559.879 2.121.562.563 1.325.879 2.121.879h7c.796 0 1.559-.316 2.121-.879.563-.562.879-1.325.879-2.121zm-17 0v7c0 .265-.105.52-.293.707-.187.188-.442.293-.707.293h-7c-.265 0-.52-.105-.707-.293-.188-.187-.293-.442-.293-.707v-7c0-.265.105-.52.293-.707.187-.188.442-.293.707-.293h7c.265 0 .52.105.707.293.188.187.293.442.293.707zm15 0v7c0 .265-.105.52-.293.707-.187.188-.442.293-.707.293h-7c-.265 0-.52-.105-.707-.293-.188-.187-.293-.442-.293-.707v-7c0-.265.105-.52.293-.707.187-.188.442-.293.707-.293h7c.265 0 .52.105.707.293.188.187.293.442.293.707zm-2.379-5.207 4.172-4.172c1.171-1.171 1.171-3.071 0-4.242l-4.172-4.172c-1.171-1.171-3.071-1.171-4.242 0l-4.172 4.172c-1.171 1.171-1.171 3.071 0 4.242l4.172 4.172c1.171 1.171 3.071 1.171 4.242 0zm-10.621-9.793c0-.796-.316-1.559-.879-2.121-.562-.563-1.325-.879-2.121-.879-1.986 0-5.014 0-7 0-.796 0-1.559.316-2.121.879-.563.562-.879 1.325-.879 2.121v7c0 .796.316 1.559.879 2.121.562.563 1.325.879 2.121.879h7c.796 0 1.559-.316 2.121-.879.563-.562.879-1.325.879-2.121zm13.379 4.207-4.172 4.172c-.39.39-1.024.39-1.414 0 0 0-4.172-4.172-4.172-4.172-.39-.39-.39-1.024 0-1.414 0 0 4.172-4.172 4.172-4.172.39-.39 1.024-.39 1.414 0 0 0 4.172 4.172 4.172 4.172.39.39.39 1.024 0 1.414zm-15.379-4.207v7c0 .265-.105.52-.293.707-.187.188-.442.293-.707.293h-7c-.265 0-.52-.105-.707-.293-.188-.187-.293-.442-.293-.707v-7c0-.265.105-.52.293-.707.187-.188.442-.293.707-.293h7c.265 0 .52.105.707.293.188.187.293.442.293.707z"/></g></svg>
                        </div>
                    </button>

                    <!-- Logo -->
                    <div class="header_logo_wrapper logo-left">
                        <div class="h2 header_logo_heading">
                            <a href="{{ route('minimal.home') }}" class="header_logo_link" aria-label="MINIMAL Home">
                                <img src="{{ \App\Support\MinimalCatalog::img('Minimal.svg') }}" alt="MINIMAL" width="120" height="24" class="header_logo_img">
                            </a>
                        </div>
                    </div>

                    <!-- Desktop Navigation -->
                    <nav class="header_navigation_wrapper" aria-label="Main Navigation">
                        <div class="header_navigation_inner logo-left">
                            <ul class="parent_wrapper">
                                <!-- SHOP Mega Menu -->
                                <li class="parent_li main-nav-block is_mega_menu">
                                    <a class="parent_link text_decoration" aria-label="SHOP" href="{{ route('minimal.collection', 'all') }}">
                                        <span class="menu_heading" data-link-title="SHOP">SHOP</span>
                                        <span class="svg_wrapper">
                                            <svg width="11" height="6" viewBox="0 0 11 6" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M5.23003 5.97674C5.13175 5.9773 5.03434 5.95847 4.94336 5.92131C4.85238 5.88415 4.76964 5.8294 4.69986 5.76019L0.219601 1.27993C0.078993 1.13932 0 0.948616 0 0.749766C0 0.550915 0.078993 0.36021 0.219601 0.219601C0.36021 0.078993 0.550915 0 0.749766 0C0.948616 0 1.13932 0.078993 1.27993 0.219601L5.23003 4.17717L9.18012 0.227069C9.32297 0.104738 9.50672 0.0408144 9.69465 0.0480733C9.88258 0.0553322 10.0608 0.133239 10.1938 0.266224C10.3268 0.399209 10.4047 0.577477 10.412 0.765406C10.4192 0.953336 10.3553 1.13708 10.233 1.27993L5.75272 5.76019C5.61364 5.89814 5.42592 5.97591 5.23003 5.97674Z" fill="white"/></svg>
                                        </span>
                                    </a>
                                    <div class="mega_menu_wrapper color-scheme-4">
                                        <div class="container header-full_width">
                                            <div class="mega_menu_inner has_img">
                                                <ul class="mega_menu_child_wrapper">
                                                    <li class="mega_menu_child_li">
                                                        <a class="h6 mega_menu_child_link menu_heading" href="{{ route('minimal.collection', 'all') }}">SHOP BY CATEGORY</a>
                                                        <ul class="mega_menu_grandchild_wrapper">
                                                            <li class="mega_menu_grandchild_li"><a class="mega_menu_grandchild_link menu_heading" href="{{ route('minimal.collection', 't-shirts') }}"><span data-link-title="Tops / T-shirt">Tops / T-shirt</span></a></li>
                                                            <li class="mega_menu_grandchild_li"><a class="mega_menu_grandchild_link menu_heading" href="{{ route('minimal.collection', 'shirt') }}"><span data-link-title="Shirts">Shirts</span></a></li>
                                                            <li class="mega_menu_grandchild_li"><a class="mega_menu_grandchild_link menu_heading" href="{{ route('minimal.collection', 'sweaters') }}"><span data-link-title="Sweaters">Sweaters</span></a></li>
                                                            <li class="mega_menu_grandchild_li"><a class="mega_menu_grandchild_link menu_heading" href="{{ route('minimal.collection', 'trousers') }}"><span data-link-title="Trousers">Trousers</span></a></li>
                                                            <li class="mega_menu_grandchild_li"><a class="mega_menu_grandchild_link menu_heading" href="{{ route('minimal.collection', 'jackets') }}"><span data-link-title="Jackets">Jackets</span></a></li>
                                                        </ul>
                                                    </li>
                                                    <li class="mega_menu_child_li">
                                                        <a class="h6 mega_menu_child_link menu_heading" href="{{ route('minimal.collections') }}">SHOP BY SEASON</a>
                                                        <ul class="mega_menu_grandchild_wrapper">
                                                            <li class="mega_menu_grandchild_li"><a class="mega_menu_grandchild_link menu_heading" href="{{ route('minimal.collection', 'winter-edit') }}"><span data-link-title="Winter Edit">Winter Edit</span></a></li>
                                                            <li class="mega_menu_grandchild_li"><a class="mega_menu_grandchild_link menu_heading" href="{{ route('minimal.collection', 'spring-summer') }}"><span data-link-title="Spring / Summer">Spring / Summer</span></a></li>
                                                            <li class="mega_menu_grandchild_li"><a class="mega_menu_grandchild_link menu_heading" href="{{ route('minimal.collection', 'everyday-essentials') }}"><span data-link-title="Everyday Essentials">Everyday Essentials</span></a></li>
                                                            <li class="mega_menu_grandchild_li"><a class="mega_menu_grandchild_link menu_heading" href="{{ route('minimal.collection', 'occasion-wear') }}"><span data-link-title="Occasion Wear">Occasion Wear</span></a></li>
                                                            <li class="mega_menu_grandchild_li"><a class="mega_menu_grandchild_link menu_heading" href="{{ route('minimal.collection', 'just-in') }}"><span data-link-title="Just In">Just In</span></a></li>
                                                        </ul>
                                                    </li>
                                                    <li class="mega_menu_child_li">
                                                        <a class="h6 mega_menu_child_link menu_heading" href="{{ route('minimal.collection', 'sale') }}">DISCOVER</a>
                                                        <ul class="mega_menu_grandchild_wrapper">
                                                            <li class="mega_menu_grandchild_li"><a class="mega_menu_grandchild_link menu_heading" href="{{ route('minimal.collection', 'bestsellers') }}"><span data-link-title="Bestsellers">Bestsellers</span></a></li>
                                                            <li class="mega_menu_grandchild_li"><a class="mega_menu_grandchild_link menu_heading" href="{{ route('minimal.collection', 'sale') }}"><span data-link-title="Sale">Sale</span></a></li>
                                                            <li class="mega_menu_grandchild_li"><a class="mega_menu_grandchild_link menu_heading" href="{{ route('minimal.collection', 'black-friday-sale') }}"><span data-link-title="Black Friday Sale">Black Friday Sale</span></a></li>
                                                            <li class="mega_menu_grandchild_li"><a class="mega_menu_grandchild_link menu_heading" href="{{ route('minimal.collection', 'cyber-monday-sale') }}"><span data-link-title="Cyber Monday Sale">Cyber Monday Sale</span></a></li>
                                                            <li class="mega_menu_grandchild_li"><a class="mega_menu_grandchild_link menu_heading" href="{{ route('minimal.collection', 'end-of-season-sale') }}"><span data-link-title="End of Season Sale">End of Season Sale</span></a></li>
                                                        </ul>
                                                    </li>
                                                    <li class="mega_menu_child_li">
                                                        <a class="h6 mega_menu_child_link menu_heading" href="{{ route('minimal.collection', 'all') }}">SHOP BY FABRIC</a>
                                                        <ul class="mega_menu_grandchild_wrapper">
                                                            <li class="mega_menu_grandchild_li"><a class="mega_menu_grandchild_link menu_heading" href="{{ route('minimal.collection', ['slug' => 'all', 'fabric' => ['Linen']]) }}"><span data-link-title="Linen">Linen</span></a></li>
                                                            <li class="mega_menu_grandchild_li"><a class="mega_menu_grandchild_link menu_heading" href="{{ route('minimal.collection', ['slug' => 'all', 'fabric' => ['Denim']]) }}"><span data-link-title="Denim">Denim</span></a></li>
                                                            <li class="mega_menu_grandchild_li"><a class="mega_menu_grandchild_link menu_heading" href="{{ route('minimal.collection', ['slug' => 'all', 'fabric' => ['Wool']]) }}"><span data-link-title="Wool">Wool</span></a></li>
                                                            <li class="mega_menu_grandchild_li"><a class="mega_menu_grandchild_link menu_heading" href="{{ route('minimal.collection', ['slug' => 'all', 'fabric' => ['Cotton']]) }}"><span data-link-title="Cotton">Cotton</span></a></li>
                                                            <li class="mega_menu_grandchild_li"><a class="mega_menu_grandchild_link menu_heading" href="{{ route('minimal.collection', ['slug' => 'all', 'fabric' => ['Merino']]) }}"><span data-link-title="Merino">Merino</span></a></li>
                                                        </ul>
                                                    </li>
                                                </ul>
                                                <a href="{{ route('minimal.collection', 'just-in') }}" class="mega_menu_img_wrapper mmi--ratio_landscape mmi--overlay mmi--size mmi--align_left" style="--mmi-color:#ffffff;--mmi-size:22px;text-decoration:none;">
                                                    <div class="mega_menu_img">
                                                        <img src="{{ \App\Support\MinimalCatalog::img('New_Project_1.png') }}" alt="Just In Collection" loading="lazy">
                                                    </div>
                                                    <div class="mega_menu_img_title"><p>JUST IN</p></div>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </li>

                                <!-- WOMEN Mega Menu -->
                                <li class="parent_li main-nav-block is_mega_menu">
                                    <a class="parent_link text_decoration" aria-label="WOMEN" href="{{ route('minimal.collection', 'women') }}">
                                        <span class="menu_heading" data-link-title="WOMEN">WOMEN</span>
                                        <span class="svg_wrapper">
                                            <svg width="11" height="6" viewBox="0 0 11 6" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M5.23003 5.97674C5.13175 5.9773 5.03434 5.95847 4.94336 5.92131C4.85238 5.88415 4.76964 5.8294 4.69986 5.76019L0.219601 1.27993C0.078993 1.13932 0 0.948616 0 0.749766C0 0.550915 0.078993 0.36021 0.219601 0.219601C0.36021 0.078993 0.550915 0 0.749766 0C0.948616 0 1.13932 0.078993 1.27993 0.219601L5.23003 4.17717L9.18012 0.227069C9.32297 0.104738 9.50672 0.0408144 9.69465 0.0480733C9.88258 0.0553322 10.0608 0.133239 10.1938 0.266224C10.3268 0.399209 10.4047 0.577477 10.412 0.765406C10.4192 0.953336 10.3553 1.13708 10.233 1.27993L5.75272 5.76019C5.61364 5.89814 5.42592 5.97591 5.23003 5.97674Z" fill="white"/></svg>
                                        </span>
                                    </a>
                                    <div class="mega_menu_wrapper color-scheme-4">
                                        <div class="container header-full_width">
                                            <div class="mega_menu_inner">
                                                <div class="mmt_grid" style="--mmt-cols: 6;">
                                                    @foreach ([
                                                        ['slug' => 'shirt-women', 'title' => 'Women - Shirt', 'img' => 'bg_2.png'],
                                                        ['slug' => 'women-jeans', 'title' => 'Women - Jeans', 'img' => 'Rectangle_150865_11.png'],
                                                        ['slug' => 'women-coats', 'title' => 'Women - Coats', 'img' => 'bg_4.png'],
                                                        ['slug' => 'women-t-shirts', 'title' => 'Women - T-Shirts', 'img' => 'bg.png'],
                                                        ['slug' => 'women-sweaters', 'title' => 'Women - Sweaters', 'img' => 'Rectangle_150865_5e33ebdd-0dca-47e3-9c43-b9df0da3099c.png'],
                                                        ['slug' => 'women-jackets', 'title' => 'Women - Jackets', 'img' => 'Rectangle_150865_1_3513ad31-2334-4e7b-9836-ece7bddb3401.png'],
                                                    ] as $idx => $tile)
                                                        <div class="mmt_item" style="--mmt-index: {{ $idx + 1 }};">
                                                            <a class="mmt_tile ratio-portrait" href="{{ route('minimal.collection', $tile['slug']) }}">
                                                                <span class="mmt_media"><img src="{{ \App\Support\MinimalCatalog::img($tile['img']) }}" alt="{{ $tile['title'] }}" loading="lazy"></span>
                                                                <span class="mmt_title menu_heading">{{ $tile['title'] }}</span>
                                                            </a>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </li>

                                <!-- MEN Mega Menu -->
                                <li class="parent_li main-nav-block is_mega_menu">
                                    <a class="parent_link text_decoration" aria-label="MEN" href="{{ route('minimal.collection', 'men') }}">
                                        <span class="menu_heading" data-link-title="MEN">MEN</span>
                                        <span class="svg_wrapper">
                                            <svg width="11" height="6" viewBox="0 0 11 6" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M5.23003 5.97674C5.13175 5.9773 5.03434 5.95847 4.94336 5.92131C4.85238 5.88415 4.76964 5.8294 4.69986 5.76019L0.219601 1.27993C0.078993 1.13932 0 0.948616 0 0.749766C0 0.550915 0.078993 0.36021 0.219601 0.219601C0.36021 0.078993 0.550915 0 0.749766 0C0.948616 0 1.13932 0.078993 1.27993 0.219601L5.23003 4.17717L9.18012 0.227069C9.32297 0.104738 9.50672 0.0408144 9.69465 0.0480733C9.88258 0.0553322 10.0608 0.133239 10.1938 0.266224C10.3268 0.399209 10.4047 0.577477 10.412 0.765406C10.4192 0.953336 10.3553 1.13708 10.233 1.27993L5.75272 5.76019C5.61364 5.89814 5.42592 5.97591 5.23003 5.97674Z" fill="white"/></svg>
                                        </span>
                                    </a>
                                    <div class="mega_menu_wrapper color-scheme-4">
                                        <div class="container header-full_width">
                                            <div class="mega_menu_inner">
                                                <div class="mmt_grid" style="--mmt-cols: 6;">
                                                    @foreach ([
                                                        ['slug' => 'men-shirt', 'title' => 'Men - Shirt', 'img' => 'Rectangle_150865_2.png'],
                                                        ['slug' => 'men-jeans', 'title' => 'Men - Jeans', 'img' => 'bg_1.png'],
                                                        ['slug' => 'men-coats', 'title' => 'Men - Coats', 'img' => 'Rectangle_150865_3.png'],
                                                        ['slug' => 'men-t-shirt', 'title' => 'Men - T-shirt', 'img' => 'bg_2_ecd6557c-0670-478c-9e32-c96f7d31e928.png'],
                                                        ['slug' => 'men-sweaters', 'title' => 'Men - Sweaters', 'img' => 'bg_3.png'],
                                                        ['slug' => 'men-jackets', 'title' => 'Men - Jackets', 'img' => 'bg_5.png'],
                                                    ] as $idx => $tile)
                                                        <div class="mmt_item" style="--mmt-index: {{ $idx + 1 }};">
                                                            <a class="mmt_tile ratio-portrait" href="{{ route('minimal.collection', $tile['slug']) }}">
                                                                <span class="mmt_media"><img src="{{ \App\Support\MinimalCatalog::img($tile['img']) }}" alt="{{ $tile['title'] }}" loading="lazy"></span>
                                                                <span class="mmt_title menu_heading">{{ $tile['title'] }}</span>
                                                            </a>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </li>

                                <li class="parent_li main-nav-block">
                                    <a class="parent_link text_decoration" aria-label="COLLECTIONS" href="{{ route('minimal.collections') }}">
                                        <span class="menu_heading" data-link-title="COLLECTIONS">COLLECTIONS</span>
                                    </a>
                                </li>

                                <!-- PRESETS Mega Menu -->
                                <li class="parent_li main-nav-block is_mega_menu">
                                    <a class="parent_link text_decoration" aria-label="PRESETS" href="{{ route('minimal.collections') }}">
                                        <span class="menu_heading" data-link-title="PRESETS">PRESETS</span>
                                        <span class="svg_wrapper">
                                            <svg width="11" height="6" viewBox="0 0 11 6" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M5.23003 5.97674C5.13175 5.9773 5.03434 5.95847 4.94336 5.92131C4.85238 5.88415 4.76964 5.8294 4.69986 5.76019L0.219601 1.27993C0.078993 1.13932 0 0.948616 0 0.749766C0 0.550915 0.078993 0.36021 0.219601 0.219601C0.36021 0.078993 0.550915 0 0.749766 0C0.948616 0 1.13932 0.078993 1.27993 0.219601L5.23003 4.17717L9.18012 0.227069C9.32297 0.104738 9.50672 0.0408144 9.69465 0.0480733C9.88258 0.0553322 10.0608 0.133239 10.1938 0.266224C10.3268 0.399209 10.4047 0.577477 10.412 0.765406C10.4192 0.953336 10.3553 1.13708 10.233 1.27993L5.75272 5.76019C5.61364 5.89814 5.42592 5.97591 5.23003 5.97674Z" fill="white"/></svg>
                                        </span>
                                    </a>
                                    <div class="mega_menu_wrapper color-scheme-4">
                                        <div class="container header-full_width">
                                            <div class="mega_menu_inner">
                                                <div class="mmt_grid" style="--mmt-cols: 5;">
                                                    @foreach ([
                                                        ['title' => 'VOLTIX', 'slug' => 'winter-edit', 'img' => '87y356un5fzzzh1p8vkp17g7ught.png'],
                                                        ['title' => 'ELARA', 'slug' => 'spring-summer', 'img' => 'Desktop_2000x2496_1.png'],
                                                        ['title' => 'SCARLET', 'slug' => 'occasion-wear', 'img' => 'Desktop_2000x2496_861ebe77-9f75-4b47-ad48-9797037a94a6.png'],
                                                        ['title' => 'MINIMAL', 'slug' => 'all', 'img' => 'Desktop_2000x2496_2.png'],
                                                        ['title' => 'FRESH', 'slug' => 'everyday-essentials', 'img' => 'Desktop_2000x2496_3.png'],
                                                    ] as $idx => $tile)
                                                        <div class="mmt_item" style="--mmt-index: {{ $idx + 1 }};">
                                                            <a class="mmt_tile ratio-portrait" href="{{ route('minimal.collection', $tile['slug']) }}">
                                                                <span class="mmt_media"><img src="{{ \App\Support\MinimalCatalog::img($tile['img']) }}" alt="{{ $tile['title'] }}" loading="lazy"></span>
                                                                <span class="mmt_title menu_heading">{{ $tile['title'] }}</span>
                                                            </a>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </li>

                                <li class="parent_li main-nav-block">
                                    <a class="parent_link text_decoration" aria-label="JOURNAL" href="{{ route('minimal.blog', 'news') }}">
                                        <span class="menu_heading" data-link-title="JOURNAL">JOURNAL</span>
                                    </a>
                                </li>

                                <li class="parent_li main-nav-block">
                                    <a class="parent_link text_decoration" aria-label="CONTACT" href="{{ route('minimal.contact') }}">
                                        <span class="menu_heading" data-link-title="CONTACT">CONTACT</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </nav>

                    <!-- Header Right Actions -->
                    <div class="header_action_wrapper">
                        <button
                            id="header_search"
                            class="header_search drawer_open_btn font_heading"
                            aria-label="Search"
                            data-drawer="search_drawer"
                            type="button"
                        >
                            <div class="icon_wrapper">
                                <svg width="23" height="23" viewBox="0 0 23 23" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10.4825 1.85083C5.7304 1.85083 1.85938 5.72185 1.85938 10.474C1.85938 15.2261 5.7304 19.1046 10.4825 19.1046C12.5123 19.1046 14.379 18.3933 15.8544 17.2123L19.4463 20.8022C19.6276 20.976 19.8697 21.0719 20.1207 21.0693C20.3718 21.0667 20.6119 20.966 20.7896 20.7885C20.9672 20.6111 21.0684 20.3712 21.0713 20.1201C21.0742 19.8691 20.9787 19.6268 20.8052 19.4453L17.2133 15.8534C18.3953 14.3758 19.1075 12.5061 19.1075 10.474C19.1075 5.72185 15.2346 1.85083 10.4825 1.85083ZM10.4825 3.76753C14.1988 3.76753 17.189 6.75772 17.189 10.474C17.189 14.1902 14.1988 17.1879 10.4825 17.1879C6.76624 17.1879 3.77604 14.1902 3.77604 10.474C3.77604 6.75772 6.76624 3.76753 10.4825 3.76753Z" fill="white"/></svg>
                            </div>
                        </button>

                        <a
                            href="{{ auth()->check() || session()->has('minimal_customer') ? route('minimal.account') : route('minimal.login') }}"
                            class="header_account font_heading"
                            aria-label="{{ auth()->check() || session()->has('minimal_customer') ? 'Dashboard' : 'Account' }}"
                        >
                            <span class="header_account_trigger">
                                <svg width="18" height="21" viewBox="0 0 18 21" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8.94205 11.0091C5.90737 11.0091 3.4375 8.53927 3.4375 5.50457C3.4375 2.46988 5.90737 0 8.94205 0C11.9767 0 14.4466 2.46988 14.4466 5.50457C14.4466 8.53927 11.9767 11.0091 8.94205 11.0091ZM8.94205 1.43598C6.70194 1.43598 4.87347 3.26445 4.87347 5.50457C4.87347 7.74469 6.70194 9.57317 8.94205 9.57317C11.1822 9.57317 13.0106 7.74469 13.0106 5.50457C13.0106 3.26445 11.1822 1.43598 8.94205 1.43598Z" fill="white"/><path d="M17.1646 20.5824C16.7721 20.5824 16.4466 20.2569 16.4466 19.8644C16.4466 16.5617 13.0769 13.8812 8.94135 13.8812C4.8057 13.8812 1.43597 16.5617 1.43597 19.8644C1.43597 20.2569 1.11048 20.5824 0.717985 20.5824C0.325487 20.5824 0 20.2569 0 19.8644C0 15.7767 4.01113 12.4452 8.94135 12.4452C13.8715 12.4452 17.8826 15.7767 17.8826 19.8644C17.8826 20.2569 17.5571 20.5824 17.1646 20.5824Z" fill="white"/></svg>
                            </span>
                        </a>

                        <a
                            href="{{ route('minimal.cart') }}"
                            class="header_cart drawer_open_btn font_heading"
                            id="cart-icon-bubble"
                            aria-label="Shopping Bag"
                            data-drawer="cart_drawer"
                        >
                            <div class="svg_wrapper">
                                <svg width="18" height="22" viewBox="0 0 18 22" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.72625 6.41178C1.59005 6.41178 1.47964 6.52219 1.47964 6.65838V19.482C1.47964 19.6182 1.59005 19.7286 1.72625 19.7286H15.5362C15.6725 19.7286 15.7828 19.6182 15.7828 19.482V6.65838C15.7828 6.52219 15.6725 6.41178 15.5362 6.41178H1.72625ZM0 6.65838C0 5.705 0.772866 4.93213 1.72625 4.93213H15.5362C16.4896 4.93213 17.2625 5.705 17.2625 6.65838V19.482C17.2625 20.4354 16.4896 21.2082 15.5362 21.2082H1.72625C0.772866 21.2082 0 20.4354 0 19.482V6.65838Z" fill="white"/><path d="M8.62982 1.47965C7.13163 1.47965 5.91714 2.69416 5.91714 4.19233V7.64484C5.91714 8.05343 5.58591 8.38466 5.17732 8.38466C4.76873 8.38466 4.4375 8.05343 4.4375 7.64484V4.19233C4.4375 1.87697 6.31446 0 8.62982 0C10.9452 0 12.8221 1.87697 12.8221 4.19233V7.64484C12.8221 8.05343 12.4909 8.38466 12.0823 8.38466C11.6737 8.38466 11.3425 8.05343 11.3425 7.64484V4.19233C11.3425 2.69416 10.128 1.47965 8.62982 1.47965Z" fill="white"/></svg>
                            </div>
                            <span class="visually-hidden">Cart</span>
                            <div class="cart_count_text">
                                <span aria-hidden="true" class="cc_text" data-cart-count-badge data-count="0 items">(0)</span>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </main-header>
</div>

<!-- Mobile Drill-Down Menu Drawer -->
<div class="drawer_wrapper color-scheme-1" id="mobile_menu_drawer" aria-hidden="true">
    <div class="drawer_wrapper_inner mobile_menu_drawer_inner" style="position:relative;">
        <div class="drawer_header">
            <h2 class="h4">MENU</h2>
            <button type="button" class="drawer_close_btn" data-drawer-close aria-label="Close menu">
                <svg width="14" height="14" viewBox="0 0 14 14" fill="none"><path d="M1 1L13 13M13 1L1 13" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
            </button>
        </div>

        <div class="mobile_menu_drawer_content_wrapper">
            <ul class="mobile_parent_ul">
                <li class="mobile_parent_li has_dropdown">
                    <a href="{{ route('minimal.collection', 'all') }}">SHOP</a>
                    <button type="button" data-mm-open="mm-shop" aria-label="Expand SHOP">
                        <span class="mm_hori"></span><span class="mm_vert"></span>
                    </button>
                </li>
                <li class="mobile_parent_li has_dropdown">
                    <a href="{{ route('minimal.collection', 'women') }}">WOMEN</a>
                    <button type="button" data-mm-open="mm-women" aria-label="Expand WOMEN">
                        <span class="mm_hori"></span><span class="mm_vert"></span>
                    </button>
                </li>
                <li class="mobile_parent_li has_dropdown">
                    <a href="{{ route('minimal.collection', 'men') }}">MEN</a>
                    <button type="button" data-mm-open="mm-men" aria-label="Expand MEN">
                        <span class="mm_hori"></span><span class="mm_vert"></span>
                    </button>
                </li>
                <li class="mobile_parent_li"><a href="{{ route('minimal.collections') }}">COLLECTIONS</a></li>
                <li class="mobile_parent_li"><a href="{{ route('minimal.blog', 'news') }}">JOURNAL</a></li>
                <li class="mobile_parent_li"><a href="{{ route('minimal.contact') }}">CONTACT</a></li>
                <li class="mobile_parent_li"><a href="{{ route('minimal.faq') }}">FAQs</a></li>
            </ul>

            <!-- Subpage: SHOP -->
            <div class="mobile_menu_next_page" id="mm-shop">
                <div class="mobile_menu_back_btn">
                    <button type="button" data-mm-back>
                        <svg width="10" height="10" viewBox="0 0 10 10"><path d="M7 1L3 5L7 9" stroke="currentColor" stroke-width="1.6" fill="none"/></svg>
                        <span>Back to Menu</span>
                    </button>
                </div>
                <ul class="mobile_child_ul">
                    <li class="mobile_child_li"><a class="mobile_child_link" href="{{ route('minimal.collection', 't-shirts') }}">Tops / T-shirt</a></li>
                    <li class="mobile_child_li"><a class="mobile_child_link" href="{{ route('minimal.collection', 'shirt') }}">Shirts</a></li>
                    <li class="mobile_child_li"><a class="mobile_child_link" href="{{ route('minimal.collection', 'sweaters') }}">Sweaters</a></li>
                    <li class="mobile_child_li"><a class="mobile_child_link" href="{{ route('minimal.collection', 'trousers') }}">Trousers</a></li>
                    <li class="mobile_child_li"><a class="mobile_child_link" href="{{ route('minimal.collection', 'jackets') }}">Jackets</a></li>
                    <li class="mobile_child_li"><a class="mobile_child_link" href="{{ route('minimal.collection', 'winter-edit') }}">Winter Edit</a></li>
                    <li class="mobile_child_li"><a class="mobile_child_link" href="{{ route('minimal.collection', 'spring-summer') }}">Spring / Summer</a></li>
                    <li class="mobile_child_li"><a class="mobile_child_link" href="{{ route('minimal.collection', 'everyday-essentials') }}">Everyday Essentials</a></li>
                    <li class="mobile_child_li"><a class="mobile_child_link" href="{{ route('minimal.collection', 'sale') }}">Sale</a></li>
                </ul>
            </div>

            <!-- Subpage: WOMEN -->
            <div class="mobile_menu_next_page" id="mm-women">
                <div class="mobile_menu_back_btn">
                    <button type="button" data-mm-back>
                        <svg width="10" height="10" viewBox="0 0 10 10"><path d="M7 1L3 5L7 9" stroke="currentColor" stroke-width="1.6" fill="none"/></svg>
                        <span>Back to Menu</span>
                    </button>
                </div>
                <ul class="mobile_child_ul">
                    <li class="mobile_child_li"><a class="mobile_child_link" href="{{ route('minimal.collection', 'shirt-women') }}">Women - Shirt</a></li>
                    <li class="mobile_child_li"><a class="mobile_child_link" href="{{ route('minimal.collection', 'women-jeans') }}">Women - Jeans</a></li>
                    <li class="mobile_child_li"><a class="mobile_child_link" href="{{ route('minimal.collection', 'women-coats') }}">Women - Coats</a></li>
                    <li class="mobile_child_li"><a class="mobile_child_link" href="{{ route('minimal.collection', 'women-t-shirts') }}">Women - T-Shirts</a></li>
                    <li class="mobile_child_li"><a class="mobile_child_link" href="{{ route('minimal.collection', 'women-sweaters') }}">Women - Sweaters</a></li>
                    <li class="mobile_child_li"><a class="mobile_child_link" href="{{ route('minimal.collection', 'women-jackets') }}">Women - Jackets</a></li>
                </ul>
            </div>

            <!-- Subpage: MEN -->
            <div class="mobile_menu_next_page" id="mm-men">
                <div class="mobile_menu_back_btn">
                    <button type="button" data-mm-back>
                        <svg width="10" height="10" viewBox="0 0 10 10"><path d="M7 1L3 5L7 9" stroke="currentColor" stroke-width="1.6" fill="none"/></svg>
                        <span>Back to Menu</span>
                    </button>
                </div>
                <ul class="mobile_child_ul">
                    <li class="mobile_child_li"><a class="mobile_child_link" href="{{ route('minimal.collection', 'men-shirt') }}">Men - Shirt</a></li>
                    <li class="mobile_child_li"><a class="mobile_child_link" href="{{ route('minimal.collection', 'men-jeans') }}">Men - Jeans</a></li>
                    <li class="mobile_child_li"><a class="mobile_child_link" href="{{ route('minimal.collection', 'men-coats') }}">Men - Coats</a></li>
                    <li class="mobile_child_li"><a class="mobile_child_link" href="{{ route('minimal.collection', 'men-t-shirt') }}">Men - T-shirt</a></li>
                    <li class="mobile_child_li"><a class="mobile_child_link" href="{{ route('minimal.collection', 'men-sweaters') }}">Men - Sweaters</a></li>
                    <li class="mobile_child_li"><a class="mobile_child_link" href="{{ route('minimal.collection', 'men-jackets') }}">Men - Jackets</a></li>
                </ul>
            </div>
        </div>

        <div class="mobile_menu_drawer_utitlities_wrapper">
            <a href="{{ auth()->check() || session()->has('minimal_customer') ? route('minimal.account') : route('minimal.login') }}" class="btn_a" style="width:100%;text-align:center;">
                {{ auth()->check() || session()->has('minimal_customer') ? 'Dashboard' : 'Sign In / Register' }}
            </a>
        </div>
    </div>
</div>
