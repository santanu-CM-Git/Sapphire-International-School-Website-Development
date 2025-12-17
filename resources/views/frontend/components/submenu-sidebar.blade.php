@props([
    'slug' => '',
    'activeItem' => ''
])

@php
    use App\Models\sub_menu;

    // Find the submenu by slug and school
    $currentSchoolSlug = $school_slug ?? request()->segment(1);
    $currentSubmenu = sub_menu::where('page_slug', $slug)
        ->whereHas('menu', function($q) use ($currentSchoolSlug) {
            $q->where('school_slug', $currentSchoolSlug);
        })
        ->first();

    if ($currentSubmenu) {
        // Get all submenus with the same menu_id
        $submenus = sub_menu::where('menu_id', $currentSubmenu->menu_id)
            ->where('status', 'Active')
            ->orderBy('order')
            ->get();

            // dd($submenus);
    } else {
        $submenus = collect();
    }
@endphp

@if ($submenus->count() > 0)
<div class="global__sidebar">
    <h2 class="f__h2__small sidebar__heading text__base__white">{{ $submenus->first()->menu->title ?? 'Menu' }}</h2>
    <div class="sidebar__list">
        <ul>
            @php
                $currentSlug = Request::segment(2) ?: 'home'; // Second segment is the page slug
            @endphp
            @foreach($submenus as $submenu)
                @php
                    // Check if this submenu is active
                    $isActive = false;

                    // Check against provided slug
                    if ($submenu->page_slug === $slug) {
                        $isActive = true;
                    }

                    // Also check against current URL slug (segment 2)
                    if ($submenu->page_slug && $submenu->page_slug === $currentSlug) {
                        $isActive = true;
                    }

                    // Check against activeItem prop if provided
                    if ($activeItem && str_replace(' ', '-', $submenu->title) === $activeItem) {
                        $isActive = true;
                    }
                @endphp
                <li>
                    @php $currentSchoolSlug = $school_slug ?? request()->segment(1); @endphp
                    <a href="{{
                        (!empty($submenu->page_slug) && $submenu->page_slug)
                            ? route('front.cms_pages', ['school_slug' => $currentSchoolSlug, 'slug' => $submenu->page_slug])
                            : ($submenu->url ?: '#')
                    }}" class="{{ $isActive ? 'active' : '' }}">
                        {{ $submenu->title }}
                        @if($submenu->sub_title)
                            <span class="sub-title">{{ $submenu->sub_title }}</span>
                        @endif
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</div>
@endif
