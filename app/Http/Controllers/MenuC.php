<?php

namespace App\Http\Controllers;

use App\Models\menu;
use App\Models\Page;
use App\Models\School;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MenuC extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $schoolSlug = 'noida';
        $menus = menu::where('school_slug', $schoolSlug)->orderBy('order')->get();
        return view('admin.menus.list', [
            'menus' => $menus,
            'school_slug' => $schoolSlug,
        ]);
    }

    public function index1()
    {
        $schoolSlug = 'crossings-republik';
        $menus = menu::where('school_slug', $schoolSlug)->orderBy('order')->get();
        return view('admin.menus.list', [
            'menus' => $menus,
            'school_slug' => $schoolSlug,
        ]);
    }

    public function index2()
    {
        $schoolSlug = 'anand-vihar-delhi';
        $menus = menu::where('school_slug', $schoolSlug)->orderBy('order')->get();
        return view('admin.menus.list', [
            'menus' => $menus,
            'school_slug' => $schoolSlug,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $schoolSlug = request('school_slug');
        $pages = Page::select('id', 'title', 'slug')
            ->when($schoolSlug, function ($q) use ($schoolSlug) {
                $q->where('school_slug', $schoolSlug);
            })
            ->get();
        $schools = School::select('name', 'slug')->orderBy('name')->get();
        return view('admin.menus.create', [
            'pages' => $pages,
            'schools' => $schools,
            'school_slug' => $schoolSlug,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validation rules
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'sub_title' => 'nullable|string|max:255',
            'page_slug' => 'nullable|string',
            'url' => 'nullable|url|max:500',
            'order' => 'required|integer|min:1',
            'status' => 'required|in:Active,Inactive',
            'icon' => 'nullable|string|max:100',
            'school_slug' => 'required|string|exists:schools,slug'
        ], [
            'title.required' => 'Menu title is required.',
            'title.max' => 'Menu title cannot exceed 255 characters.',
            'sub_title.max' => 'Sub title cannot exceed 255 characters.',
            'url.url' => 'Please enter a valid URL.',
            'url.max' => 'URL cannot exceed 500 characters.',
            'order.required' => 'Order is required.',
            'order.integer' => 'Order must be a number.',
            'order.min' => 'Order must be at least 1.',
            'status.required' => 'Status is required.',
            'status.in' => 'Status must be either Active or Inactive.',
            'icon.max' => 'Icon class cannot exceed 100 characters.',
            'school_slug.required' => 'School is required.',
            'school_slug.exists' => 'Selected school is invalid.'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            // Create menu item
            $menu = menu::create([
                'title' => $request->title,
                'sub_title' => $request->sub_title,
                'page_slug' => $request->page_slug,
                'url' => $request->url,
                'order' => $request->order,
                'status' => $request->status,
                'icon' => $request->icon,
                'school_slug' => $request->school_slug,
            ]);

            $schoolSlug = $request->school_slug;
            $targetRoute = 'menus.index';
            if (\Illuminate\Support\Facades\Route::has('admin.menus.' . $schoolSlug)) {
                $targetRoute = 'admin.menus.' . $schoolSlug;
            }
            return redirect()->route($targetRoute)
                ->with('success', 'Menu item created successfully!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to create menu item: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $menu = menu::findOrFail($id);
        return view('admin.menus.show', compact('menu'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $menu = menu::findOrFail($id);
        $pages = Page::select('id', 'title', 'slug')
            ->when($menu->school_slug, function ($q) use ($menu) {
                $q->where('school_slug', $menu->school_slug);
            })
            ->get();
        $schools = School::select('name', 'slug')->orderBy('name')->get();
        return view('admin.menus.edit', [
            'menu' => $menu,
            'pages' => $pages,
            'schools' => $schools,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $menu = menu::findOrFail($id);

        // Validation rules
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'sub_title' => 'nullable|string|max:255',
            'page_slug' => 'nullable|string',
            'url' => 'nullable|url|max:500',
            'order' => 'required|integer|min:1',
            'status' => 'required|in:Active,Inactive',
            'icon' => 'nullable|string|max:100',
            'school_slug' => 'required|string|exists:schools,slug'
        ], [
            'title.required' => 'Menu title is required.',
            'title.max' => 'Menu title cannot exceed 255 characters.',
            'sub_title.max' => 'Sub title cannot exceed 255 characters.',
            'url.url' => 'Please enter a valid URL.',
            'url.max' => 'URL cannot exceed 500 characters.',
            'order.required' => 'Order is required.',
            'order.integer' => 'Order must be a number.',
            'order.min' => 'Order must be at least 1.',
            'status.required' => 'Status is required.',
            'status.in' => 'Status must be either Active or Inactive.',
            'icon.max' => 'Icon class cannot exceed 100 characters.',
            'school_slug.required' => 'School is required.',
            'school_slug.exists' => 'Selected school is invalid.'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            // Update menu item
            $menu->update([
                'title' => $request->title,
                'sub_title' => $request->sub_title,
                'page_slug' => $request->page_slug,
                'url' => $request->url,
                'order' => $request->order,
                'status' => $request->status,
                'icon' => $request->icon,
                'school_slug' => $request->input('school_slug', $menu->school_slug),
            ]);

            $schoolSlug = $request->input('school_slug', $menu->school_slug);
            $targetRoute = 'menus.index';
            if (\Illuminate\Support\Facades\Route::has('admin.menus.' . $schoolSlug)) {
                $targetRoute = 'admin.menus.' . $schoolSlug;
            }
            return redirect()->route($targetRoute)
                ->with('success', 'Menu item updated successfully!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to update menu item: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $menu = menu::findOrFail($id);
            $menu->delete();

            return redirect()->route('menus.index')
                ->with('success', 'Menu item deleted successfully!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to delete menu item: ' . $e->getMessage());
        }
    }
}
