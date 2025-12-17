<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SeoMeta;
use App\Models\School;
use App\Models\menu;
use Illuminate\Http\Request;

class SeoController extends Controller
{
    public function index(Request $request)
    {
        $schools = School::orderBy('name')->get();
        $schoolSlug = $request->get('school_slug') ?: optional(optional(auth()->user())->school)->slug ?: 'noida';

        $menus = menu::with('sub_menus')
            ->where('school_slug', $schoolSlug)
            ->orderBy('order')
            ->get();

        $items = [];
        $items = [
            ['title' => 'Home', 'slug' => 'home'],
        ];
        foreach ($menus as $m) {
            if (!empty($m->page_slug)) {
                $items[] = [
                    'title' => $m->title,
                    'slug' => $m->page_slug,
                ];
            }
            foreach ($m->sub_menus as $sm) {
                if (!empty($sm->page_slug)) {
                    $items[] = [
                        'title' => $sm->title,
                        'slug' => $sm->page_slug,
                    ];
                }
            }
        }

        // Attach existing SEO info
        $seoBySlug = SeoMeta::where('school_slug', $schoolSlug)
            ->whereIn('slug', collect($items)->pluck('slug')->all())
            ->get()
            ->keyBy('slug');

        return view('admin.seo.index', compact('schools', 'schoolSlug', 'items', 'seoBySlug'));
    }

    public function edit(string $school_slug, string $slug)
    {
        $seo = SeoMeta::firstOrNew([
            'school_slug' => $school_slug,
            'slug' => $slug,
        ]);

        return view('admin.seo.edit', compact('seo', 'school_slug', 'slug'));
    }

    public function update(Request $request, string $school_slug, string $slug)
    {
        $data = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'keywords' => ['nullable', 'string'],
            'head_html' => ['nullable', 'string'],
            'json_ld' => ['nullable', 'string'],
        ]);

        $seo = SeoMeta::updateOrCreate(
            ['school_slug' => $school_slug, 'slug' => $slug],
            $data + ['school_slug' => $school_slug, 'slug' => $slug]
        );

        return redirect()
            ->route('admin.seo.index', ['school_slug' => $school_slug])
            ->with('success', 'SEO updated for ' . $slug);
    }
}


