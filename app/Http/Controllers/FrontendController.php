<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Page;
use App\Models\Template;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use App\Models\PageMenu;
use App\Models\ContactInfo;
use App\Models\Setting;
use App\Models\menu;
use App\Models\sub_menu;
use App\Models\Story;
use App\Models\Event;
use App\Models\School;

class FrontendController extends Controller
{
    /**
     * Keys stored as JSON within the settings table.
     *
     * @var array<string>
     */
    private array $jsonSettingKeys = [
        'social_media',
        'quick_link_one',
        'quick_link_two',
        'quick_link_one_crossings',
        'quick_link_two_crossings',
        'quick_link_one_anand',
        'quick_link_two_anand',
        'bottom_footer_menu',
    ];

    /**
     * Cache settings per request to avoid repeated queries.
     */
    private ?array $cachedSettings = null;

    public function landing()
    {
        return view('frontend.landing');
    }

    public function home1() {
        return redirect()->route('front.cms_pages', ['school_slug' => 'noida', 'slug' => 'home']);
    }

    public function home2() {
        // dd(1);
        return redirect()->route('front.cms_pages', ['school_slug' => 'crossings-republik', 'slug' => 'home']);
    }

    public function home3() {
        return redirect()->route('front.cms_pages', ['school_slug' => 'anand-vihar-delhi', 'slug' => 'home']);
    }


    public function cms_pages ($school_slug, $slug) {
        Log::info('CMS_PAGES FUNCTION CALLED with school_slug: ' . $school_slug . ' and slug: ' . $slug);

        // First, verify the school exists
        $school = School::where('slug', $school_slug)->first();
        if (!$school) {
            abort(404, 'School not found');
        }
        // dd($school);

        // Find the page with both school_slug and slug
        $page = Page::with('template')->where('slug', $slug)->where('school_slug', $school_slug)->first();
        // Get main menus with their submenus, ordered properly, filtered by school
        $page_menus = menu::with(['sub_menus' => function($query) {
            $query->where('status', 'Active')->orderBy('order');
        }])
        ->where('status', 'Active')
        ->where('school_slug', $school_slug)
        ->orderBy('order')
        ->get();

        // dd($page_menus);

        $contact_info = ContactInfo::all();
        $settings = $this->prepareSettingsForSchool($school_slug);

        // Check if page exists before accessing template
        if (!$page) {
            abort(404, 'Page not found');
        }

        // Check if page has template relationship
        if (!$page->template) {
            abort(404, 'Page template not found');
        }

        $template = Template::where('slug', $page->template->slug)->first();

        // Debug: Log template info
        Log::info('CMS_PAGES - Template slug: ' . ($page->template ? $page->template->slug : 'No template'));
        Log::info('CMS_PAGES - Template frontend view: ' . ($template ? $template->frontend_view_file : 'No template found'));
        $menu_id = sub_menu::where('page_slug', $slug)
            ->whereHas('menu', function($q) use ($school_slug) {
                $q->where('school_slug', $school_slug);
            })
            ->value('menu_id');
        $menu_title = menu::where('id', $menu_id)->value('title');
        $sub_menu = sub_menu::where('menu_id', $menu_id)->orderBy('order')->get();

        // Get stories data for incredible stories page
        $stories = [];
        $featured_stories = [];
        if ($slug === 'incredible-stories') {
            $stories = Story::orderBy('order', 'desc')->latest()->get();
            $featured_stories = Story::where('featured',1)->orderBy('order', 'asc')->latest()->get();
        }
        // dd($stories);
        // Get events and blogs data for home page
        $archive_events = [];
        $upcoming_events = [];
        $blog_posts = [];

        // Check if this is the home page (either by slug or by template)
        $is_home_page = ($slug === 'home' || $slug === '' || ($page && $page->template && $page->template->frontend_view_file === 'frontend.home'));

        // Debug: Log page info
        Log::info('CMS_PAGES - Slug: ' . $slug);
        Log::info('CMS_PAGES - Page exists: ' . ($page ? 'Yes' : 'No'));
        if($page && $page->template) {
            Log::info('CMS_PAGES - Template file: ' . $page->template->frontend_view_file);
        }
        Log::info('CMS_PAGES - Is home page: ' . ($is_home_page ? 'Yes' : 'No'));

        if ($is_home_page) {
            $current_date = now()->format('Y-m-d');
            $current_datetime = now();

            // For testing: If no past events, show the 2 most recent events as "archive"
            $archive_events = Event::where('category', 'Event')
                ->where('is_active', true)
                ->where('event_date', '<', $current_datetime)
                ->orderBy('event_date', 'desc')
                ->limit(2)
                ->get();



            // If no archive events found, show 2 most recent events for testing
            if($archive_events->count() == 0) {
                $archive_events = Event::where('category', 'Event')
                    ->where('is_active', true)
                    ->orderBy('event_date', 'desc')
                    ->limit(2)
                    ->get();
            }



            $upcoming_events = Event::where('category', 'Event')
                ->where('is_active', true)
                ->where('event_date', '>=', $current_datetime)
                ->orderBy('event_date', 'asc')
                ->get();

            // If we used fallback for archive events, exclude those from upcoming
            if($archive_events->count() > 0 && $archive_events->first()->event_date >= $current_datetime) {
                $archive_ids = $archive_events->pluck('id')->toArray();
                $upcoming_events = $upcoming_events->whereNotIn('id', $archive_ids);
            }

            $blog_posts = Event::where('category', 'Blog')
                ->where('is_active', true)
                ->orderBy('created_at', 'desc')
                ->limit(3)
                ->get();

            // Debug: Log the fetched data
            // \Log::info('CMS_PAGES - Fetched Archive Events: ' . $archive_events->count());
            // \Log::info('CMS_PAGES - Fetched Upcoming Events: ' . $upcoming_events->count());
            // \Log::info('CMS_PAGES - Fetched Blog Posts: ' . $blog_posts->count());
        } else {
            Log::info('CMS_PAGES - Not a home page, skipping data fetch');
        }

        // Debug: Log what data is being passed to view
        // \Log::info('CMS_PAGES - Archive Events Count: ' . (isset($archive_events) ? count($archive_events) : 'not set'));
        // \Log::info('CMS_PAGES - Upcoming Events Count: ' . (isset($upcoming_events) ? count($upcoming_events) : 'not set'));
        // \Log::info('CMS_PAGES - Blog Posts Count: ' . (isset($blog_posts) ? count($blog_posts) : 'not set'));

        return view($template->frontend_view_file, [
            'page' => $page,
            'school' => $school,
            'school_slug' => $school_slug,
            'page_menus' => $page_menus ?? [],
            'contact_info' => $contact_info,
            'contact_info0' => $contact_info[0] ?? null,
            'contact_info1' => $contact_info[1] ?? null,
            'contact_info2' => $contact_info[2] ?? null,
            'settings' => $settings,
            'current_slug' => $slug,
            'menu_id' => $menu_id,
            'menu_title' => $menu_title,
            'sub_menu' => $sub_menu,
            'stories' => $stories,
            'featured_stories' => $featured_stories,
            'archive_events' => $archive_events,
            'upcoming_events' => $upcoming_events,
            'blog_posts' => $blog_posts
        ]);
    }


    // public function ourLegacy () {
    //     $page = Page::where('slug', 'our-legacy')->first();
    //     return view('frontend.legacy', [
    //         'page' => $page
    //     ]);
    // }

    // public function ourCoreValues () {
    //     $page = Page::where('slug', 'our-core-values')->first();
    //     return view('frontend.ourCoreValues', [
    //         'page' => $page
    //     ]);
    // }

    // public function whySapphire () {
    //     $page = Page::where('slug', 'why-sapphire')->first();
    //     return view('frontend.whySapphire', [
    //         'page' => $page
    //     ]);
    // }

    // public function leaderMessage () {
    //     $page = Page::where('slug', 'our-leaders')->first();
    //     return view('frontend.leaderMessage', [
    //         'page' => $page
    //     ]);
    // }

    // public function awardsAccolades () {
    //     $page = Page::where('slug', 'awards-and-accolades')->first();
    //     return view('frontend.awardsAccolades', [
    //         'page' => $page
    //     ]);
    // }

    // public function curriculumPedagogy () {
    //     $page = Page::where('slug', 'curriculum-pedagogy')->first();
    //     return view('frontend.curriculumPedagogy', [
    //         'page' => $page
    //     ]);
    // }

    // public function learningStages () {
    //     $page = Page::where('slug', 'learning-stages')->first();
    //     return view('frontend.learningStages', [
    //         'page' => $page
    //     ]);
    // }

    // public function safetySecurity () {
    //     $page = Page::where('slug', 'safety-and-security')->first();
    //     return view('frontend.safetySecurity', [
    //         'page' => $page
    //     ]);
    // }

    // public function schoolInfrastructure () {
    //     $page = Page::where('slug', 'school-infrastructure')->first();
    //     return view('frontend.schoolInfrastructure', [
    //         'page' => $page
    //     ]);
    // }

    public function eventDetails($id) {
        $event = Event::findOrFail($id);
        $schoolSlug = request()->segment(1) ?: 'noida';

        // Get main menus with their submenus, ordered properly
        $page_menus = menu::with(['sub_menus' => function($query) {
            $query->where('status', 'Active')->orderBy('order');
        }])
        ->where('status', 'Active')
        ->where('school_slug', $schoolSlug)
        ->orderBy('order')
        ->get();

        $contact_info = ContactInfo::all();
        $settings = $this->prepareSettingsForSchool($schoolSlug);

        // Get menu information for sidebar
        $menu_id = null;
        $menu_title = null;
        $sub_menu = collect();

        // Get related events/blogs
        $related_posts = Event::where('category', $event->category)
            ->where('id', '!=', $event->id)
            ->where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->limit(3)
            ->get();

        return view('frontend.event-details', [
            'event' => $event,
            'page_menus' => $page_menus ?? [],
            'contact_info' => $contact_info,
            'contact_info0' => $contact_info[0] ?? null,
            'contact_info1' => $contact_info[1] ?? null,
            'contact_info2' => $contact_info[2] ?? null,
            'settings' => $settings,
            'menu_id' => $menu_id,
            'menu_title' => $menu_title,
            'sub_menu' => $sub_menu,
            'related_posts' => $related_posts,
            'school_slug' => $schoolSlug,
        ]);
    }

    public function blogList() {
        // If accessed via global route /blogs, there is no school segment; default to 'noida'
        $schoolSlug = request()->segment(1) ?: 'noida';
        if (!$schoolSlug || in_array($schoolSlug, ['blogs', 'blog'])) {
            $schoolSlug = 'noida';
        }

        // Get main menus with their submenus, ordered properly and filtered by school
        $page_menus = menu::with(['sub_menus' => function($query) {
            $query->where('status', 'Active')->orderBy('order');
        }])
        ->where('status', 'Active')
        ->where('school_slug', $schoolSlug)
        ->orderBy('order')
        ->get();

        $contact_info = ContactInfo::all();
        $settings = $this->prepareSettingsForSchool($schoolSlug);

        $blog_posts = Event::where('category', 'Blog')
            ->where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('frontend.blog.blog-list', [
            'blog_posts' => $blog_posts,
            'page_menus' => $page_menus ?? [],
            'contact_info' => $contact_info,
            'contact_info0' => $contact_info[0] ?? null,
            'contact_info1' => $contact_info[1] ?? null,
            'contact_info2' => $contact_info[2] ?? null,
            'settings' => $settings,
            'school_slug' => $schoolSlug,
        ]);
    }

    public function blogDetails($school_slug, $slug) {
        $blog = Event::where('category', 'Blog')
            ->where('is_active', true)
            ->where('slug', $slug)
            ->firstOrFail();
        // If accessed via global route /blog/{id}, there is no school segment; default to 'noida'
        $schoolSlug = $school_slug; //request()->segment(1);
        if (!$schoolSlug || $schoolSlug === 'blog') {
            $schoolSlug = 'noida';
        }

        // Get main menus with their submenus, ordered properly and filtered by school
        $page_menus = menu::with(['sub_menus' => function($query) {
            $query->where('status', 'Active')->orderBy('order');
        }])
        ->where('status', 'Active')
        ->where('school_slug', $schoolSlug)
        ->orderBy('order')
        ->get();

        $contact_info = ContactInfo::all();
        $settings = $this->prepareSettingsForSchool($schoolSlug);

        // Get related blog posts
        $related_posts = Event::where('category', 'Blog')
            ->where('id', '!=', $blog->id)
            ->where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->limit(3)
            ->get();

        return view('frontend.blog.blog-details', [
            'blog' => $blog,
            'page_menus' => $page_menus ?? [],
            'contact_info' => $contact_info,
            'contact_info0' => $contact_info[0] ?? null,
            'contact_info1' => $contact_info[1] ?? null,
            'contact_info2' => $contact_info[2] ?? null,
            'settings' => $settings,
            'related_posts' => $related_posts,
            'school_slug' => $schoolSlug,
        ]);
    }

    public function faqList() {
        $schoolSlug = request()->segment(1);
        // dd($schoolSlug);
        $schoolSlug = request()->segment(1) ?: 'noida';
        // Get main menus with their submenus, ordered properly and filtered by school
        $page_menus = menu::with(['sub_menus' => function($query) {
            $query->where('status', 'Active')->orderBy('order');
        }])
        ->where('status', 'Active')
        ->where('school_slug', $schoolSlug)
        ->orderBy('order')
        ->get();

        $faq_posts = Page::where('slug', 'faq')->where('school_slug', $schoolSlug)
            ->get();

        // dd($faq_posts);

        $contact_info = ContactInfo::all();
        $settings = $this->prepareSettingsForSchool($schoolSlug);

        return view('frontend.faq.faq-list', [
            'faq_posts' => $faq_posts,
            'page_menus' => $page_menus ?? [],
            'contact_info' => $contact_info,
            'contact_info0' => $contact_info[0] ?? null,
            'contact_info1' => $contact_info[1] ?? null,
            'contact_info2' => $contact_info[2] ?? null,
            'settings' => $settings,
            'school_slug' => $schoolSlug,
        ]);
    }

    /**
     * Retrieve all settings as an associative array with decoded JSON values.
     */
    private function getAllSettings(): array
    {
        if ($this->cachedSettings !== null) {
            return $this->cachedSettings;
        }

        $settings = Cache::rememberForever('site_settings_resolved', function () {
            $resolved = [];

            Setting::all()->each(function (Setting $record) use (&$resolved) {
                $rawValue = $record->getRawOriginal('value');
                $decodedValue = $this->decodeJson($rawValue);

                if ($record->key === 'site_settings' && is_array($decodedValue)) {
                    $resolved = array_merge($resolved, $decodedValue);
                    return;
                }

                if (in_array($record->key, $this->jsonSettingKeys, true)) {
                    // Ensure we always return an array for JSON array fields
                    if (is_array($decodedValue)) {
                        $resolved[$record->key] = $decodedValue;
                    } elseif (is_string($decodedValue)) {
                        // Try to decode again in case it's a JSON string
                        $doubleDecoded = json_decode($decodedValue, true);
                        $resolved[$record->key] = is_array($doubleDecoded) ? $doubleDecoded : [];
                    } else {
                        $resolved[$record->key] = [];
                    }
                    return;
                }

                $resolved[$record->key] = $decodedValue ?? $rawValue;
            });

            return $resolved;
        });

        return $this->cachedSettings = $settings;
    }

    /**
     * Merge base settings with campus-specific header configuration.
     */
    private function prepareSettingsForSchool(string $schoolSlug): array
    {
        $allSettings = $this->getAllSettings();
        $headerOverrides = $this->resolveHeaderSettings($schoolSlug, $allSettings);

        return array_merge($allSettings, $headerOverrides);
    }

    /**
     * Resolve header-related settings for the provided school slug.
     */
    private function resolveHeaderSettings(string $schoolSlug, array $settings): array
    {
        $fields = [
            'header_logo',
            'sub_logo',
            'header_contact_number',
            'header_video_url',
        ];

        $prefixMap = [
            'crossings-republik' => 'cross',
            'anand-vihar-delhi' => 'anand',
        ];

        $prefix = $prefixMap[$schoolSlug] ?? null;
        $resolved = [];

        foreach ($fields as $field) {
            if ($prefix) {
                $prefixedKey = "{$prefix}_{$field}";
                $resolved[$field] = $settings[$prefixedKey] ?? $settings[$field] ?? null;
            } else {
                $resolved[$field] = $settings[$field] ?? null;
            }
        }

        return $resolved;
    }

    /**
     * Safely decode JSON, returning null when the payload is not valid JSON.
     */
    private function decodeJson(string|null $value): array|string|null
    {
        if ($value === null || $value === '') {
            return null;
        }

        $decoded = json_decode($value, true);

        return json_last_error() === JSON_ERROR_NONE ? $decoded : null;
    }
}
