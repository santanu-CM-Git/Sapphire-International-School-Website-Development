@props([
    'title' => '',
    'items' => [],
    'activeItem' => ''
])

@if (count($items))
<div class="global__sidebar">
    <h2 class="f__h2__small sidebar__heading text__base__white">{{ $menu_title ?? '' }}</h2>
    <div class="sidebar__list">
        <ul>
            @php
                $currentSlug = Request::segment(2); // Second segment is the page slug
                // Filter only active menu items and sort by order
                $activeSubMenus = $sub_menu->where('status', 'Active')->sortBy('order');
            @endphp
            @foreach($activeSubMenus as $item)
                @php
                    // Check if this item is active
                    $isActive = false;

                    // Compare with activeItem prop (passed from page)
                    if ($activeItem && str_replace(' ', '-', $item->title) === $activeItem) {
                        $isActive = true;
                    }

                    // Also check against current URL slug (segment 2)
                    if ($item->page_slug && $item->page_slug === $currentSlug) {
                        $isActive = true;
                    }
                @endphp
                <li>
                    @php $currentSchoolSlug = $school_slug ?? request()->segment(1); @endphp
                    <a href="{{
                        (!empty($item->page_slug) && $item->page_slug)
                            ? route('front.cms_pages', ['school_slug' => $currentSchoolSlug, 'slug' => $item->page_slug])
                            : ($item->url ?: '#')
                    }}" class="{{ $isActive ? 'active' : '' }}">
                        {{ $item->title }}
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</div>
@endif
